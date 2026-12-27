<?php

namespace Tests\Feature;

use App\Models\product_category;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAreaTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $this->seed(DatabaseSeeder::class);

        return User::factory()->create(['is_admin' => true]);
    }

    public function test_old_form_addresses_lead_to_the_list_pages(): void
    {
        $this->actingAs($this->admin());

        $this->get('/products/create')->assertRedirect('/products');
        $this->get('/products/1/edit')->assertRedirect('/products');
        $this->get('/product_categories/1')->assertRedirect('/product_categories');
        $this->get('/aboutus/create')->assertRedirect('/aboutus');
    }

    public function test_a_category_needs_a_name_and_every_delete_asks_first(): void
    {
        $this->actingAs($this->admin());

        $before = product_category::count();
        $this->from('/product_categories')->post('/product_categories', ['name' => '', 'description' => ''])
            ->assertRedirect('/product_categories')->assertSessionHasErrors(['name', 'description']);
        $this->assertSame($before, product_category::count());

        $html = $this->get('/product_categories')->assertOk()->getContent();
        $this->assertSame($before, substr_count($html, 'return confirm('));
    }

    public function test_unknown_page_shows_the_store_not_found_page(): void
    {
        $this->get('/nope')->assertNotFound()->assertSee('This page does not exist');
    }
}
