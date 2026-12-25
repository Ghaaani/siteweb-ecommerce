<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\checkout;
use App\Models\product;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Tests\TestCase;

class CartSessionTest extends TestCase
{
    use RefreshDatabase;

    private product $product;

    protected function setUp(): void
    {
        parent::setUp();
        Http::preventStrayRequests();
        config([
            'services.stripe.key' => null,
            'services.stripe.publishable' => null,
            'services.paypal.client_id' => null,
            'services.paypal.client_secret' => null,
        ]);
        $this->seed(DatabaseSeeder::class);
        $this->product = product::firstOrFail();
    }

    private function addItem(): int
    {
        return $this->postJson("/insert-Poduct/{$this->product->id}")
            ->assertOk()->assertJsonCount(1, 'cart')
            ->assertJsonMissingPath('cart.0.cart_key')->json('cart.0.id');
    }

    private function billing(string $method = 'card'): array
    {
        return ['name' => 'Test Shopper', 'email' => 'shopper@example.test', 'payment_method' => $method];
    }

    public function test_two_sessions_have_separate_carts_and_cannot_edit_each_others_items(): void
    {
        $first = $this->addItem();
        $key = session('cart_key');
        $this->assertTrue(Str::isUuid($key));
        $this->withSession(['cart_key' => (string) Str::uuid()]);
        $this->getJson('/cart')->assertOk()->assertJsonCount(0, 'products');
        $this->getJson('/checkout')->assertOk()->assertJsonPath('cart.total', 0);

        foreach (['inc-quantity', 'dec-quantity', 'update-product-quantity', 'remove-product'] as $path) {
            $this->postJson("/{$path}/{$first}", ['quantity' => 8])->assertNotFound();
        }

        $second = $this->addItem();
        $this->assertNotSame($first, $second);
        $this->postJson("/inc-quantity/{$second}")->assertOk();
        $this->withSession(['cart_key' => $key])->getJson('/cart')
            ->assertJsonCount(1, 'products')->assertJsonPath('products.0.id', $first)
            ->assertJsonPath('products.0.quantity', 1);
    }

    public function test_demo_checkout_only_converts_the_current_cart_and_protects_order_details(): void
    {
        $other = $this->addItem();
        $otherKey = session('cart_key');
        $this->withSession(['cart_key' => (string) Str::uuid()]);
        $this->postJson('/checkout', $this->billing())->assertStatus(422);
        $mine = $this->addItem();
        $this->get('/checkout')->assertOk()->assertSee('Demo checkout')->assertDontSee('id="card-number"', false);
        $order = $this->postJson('/checkout', $this->billing())->assertOk()->json('checkout_id');

        $this->assertDatabaseHas('cart_items', ['id' => $other]);
        $this->assertDatabaseMissing('cart_items', ['id' => $mine]);
        $this->assertDatabaseCount('order_items', 1);
        $this->assertDatabaseHas('order_items', ['checkout_id' => $order, 'quantity' => 1]);
        $this->postJson("/checkout/{$order}/paid")->assertOk()->assertJsonMissingPath('checkout.cart_key');
        $this->get("/checkout/success/{$order}")->assertOk()->assertSee('shopper@example.test');

        $this->withSession(['cart_key' => $otherKey]);
        $this->get("/checkout/success/{$order}")->assertNotFound();
        $this->get("/checkout/{$order}/payment")->assertNotFound();
        $this->postJson("/checkout/{$order}/payment/card")->assertNotFound();
        $this->postJson("/checkout/{$order}/paid")->assertNotFound();
    }

    public function test_unowned_legacy_rows_remain_in_storage_but_out_of_active_carts(): void
    {
        DB::table('cart_items')->insert([
            'product_id' => $this->product->id,
            'name' => 'Legacy item',
            'prix' => 10,
            'quantity' => 4,
        ]);
        $this->getJson('/cart')->assertJsonCount(0, 'products');
        $this->addItem();
        $this->postJson('/checkout', $this->billing())->assertOk();
        $this->assertDatabaseHas('cart_items', ['cart_key' => null, 'quantity' => 4]);
    }

    public function test_only_the_matching_demo_return_completes_a_pending_order(): void
    {
        $this->addItem();
        $result = $this->postJson('/checkout', $this->billing('paypal'))->assertOk()->json();
        $id = $result['checkout_id'];
        $this->postJson("/checkout/{$id}/paid")->assertStatus(409);
        $this->get("/paypal/return?checkout_id={$id}&token=incorrect")->assertStatus(422);
        $this->assertDatabaseHas('checkouts', ['id' => $id, 'payment_status' => 'pending']);
        $this->get($result['redirect_url'])->assertRedirect("/checkout/success/{$id}");
        $this->assertDatabaseHas('checkouts', ['id' => $id, 'payment_status' => 'paid']);
    }

    public function test_failed_provider_capture_leaves_payment_pending(): void
    {
        config([
            'services.paypal.client_id' => 'fixture-id',
            'services.paypal.client_secret' => 'fixture-secret',
            'services.paypal.mode' => 'sandbox',
        ]);
        Http::fake([
            '*/checkout/orders' => Http::response([
                'id' => 'TEST-ORDER',
                'links' => [
                    ['rel' => 'self', 'href' => 'https://example.test/details'],
                    ['rel' => 'approve', 'href' => 'https://example.test/approve'],
                ],
            ]),
            '*/TEST-ORDER/capture' => Http::response(['status' => 'DENIED']),
        ]);
        $this->addItem();
        $id = $this->postJson('/checkout', $this->billing('paypal'))->assertOk()
            ->assertJsonPath('redirect_url', 'https://example.test/approve')->json('checkout_id');
        $this->get("/paypal/return?checkout_id={$id}&token=TEST-ORDER")->assertStatus(422);
        Http::assertSentCount(2);
        $this->assertDatabaseHas('checkouts', ['id' => $id, 'payment_status' => 'pending']);
    }

    public function test_login_does_not_claim_another_sessions_guest_orders_by_email(): void
    {
        $user = User::factory()->create(['email' => 'shopper@example.test', 'password' => 'test-password', 'is_admin' => false]);
        $this->addItem();
        $other = $this->postJson('/checkout', $this->billing())->json('checkout_id');
        $this->withSession(['cart_key' => (string) Str::uuid()]);
        $this->addItem();
        $mine = $this->postJson('/checkout', $this->billing())->json('checkout_id');
        $this->post('/login', ['email' => $user->email, 'password' => 'test-password'])->assertRedirect('/account');
        $this->assertNull(checkout::findOrFail($other)->user_id);
        $this->assertSame($user->id, checkout::findOrFail($mine)->user_id);
        $this->get("/checkout/success/{$other}")->assertNotFound();
        $this->get("/checkout/success/{$mine}")->assertOk();
    }

    public function test_invalid_product_and_quantity_leave_the_cart_unchanged(): void
    {
        $this->postJson('/insert-Poduct/999999')->assertNotFound();
        $id = $this->addItem();
        $this->postJson("/update-product-quantity/{$id}", ['quantity' => 0])
            ->assertStatus(422)->assertJsonValidationErrors('quantity');
        $this->assertDatabaseHas('cart_items', ['id' => $id, 'quantity' => 1]);
    }

    public function test_incomplete_provider_configuration_preserves_the_cart(): void
    {
        config(['services.stripe.publishable' => 'fixture', 'services.paypal.client_id' => 'fixture']);
        $this->addItem();
        $this->postJson('/checkout', $this->billing())->assertStatus(503);
        $this->postJson('/checkout', $this->billing('paypal'))->assertStatus(503);
        $this->assertDatabaseCount('cart_items', 1);
        $this->assertDatabaseCount('checkouts', 0);
    }
}
