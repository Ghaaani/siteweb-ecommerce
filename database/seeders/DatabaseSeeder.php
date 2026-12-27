<?php

namespace Database\Seeders;

use App\Models\about_us;
use App\Models\contact;
use App\Models\product;
use App\Models\product_category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed demo data so every page of the shop renders with content.
     */
    public function run(): void
    {
        // Admin account comes from the environment so no default password ever exists.
        $adminEmail = config('app.admin_email');
        $adminPassword = config('app.admin_password');

        if ($adminEmail && $adminPassword) {
            User::updateOrCreate(
                ['email' => $adminEmail],
                ['name' => 'Admin', 'password' => Hash::make($adminPassword), 'is_admin' => true]
            );
        }

        // Demo catalog: names and descriptions match the bundled photos (all phones).
        // The models are fictional; replace them with real stock and photos.
        $categories = collect(['Smartphones', 'Large screens', 'Bundles'])->mapWithKeys(fn ($name) => [
            $name => product_category::firstOrCreate(['name' => $name], ['description' => "$name in the demo catalog"]),
        ]);

        $catalog = [
            1 => ['Slim case bundle, navy', 'A phone with a slim navy case, shown from the back and the front.', 189, 'Bundles', 'Popular Product'],
            2 => ['Aria S, silver', 'A slim silver phone with a brushed back, shown at an angle.', 249, 'Smartphones', null],
            3 => ['Aria Max, white', 'A large-screen phone in white, shown lying at an angle.', 349, 'Large screens', 'Popular Product'],
            4 => ['Nova 5, white', 'A white phone with a metal frame, shown lying flat.', 279, 'Smartphones', 'Popular Product'],
            5 => ['Duo pack, gold and white', 'Two phones in one order: a gold model and a white model.', 459, 'Bundles', null],
            6 => ['Note Pen, white', 'A large-screen phone with its own pen, shown upright.', 399, 'Large screens', null],
            7 => ['Nova Z, silver', 'A silver phone with a glass back, shown from the front and the back.', 319, 'Smartphones', 'Popular Product'],
            8 => ['Aria Slim, gold', 'A thin phone with a gold frame, shown from the side and the front.', 229, 'Smartphones', null],
        ];

        // Copy the bundled demo images to where the app expects uploaded product images.
        $target = storage_path('app/public/images/product');
        File::ensureDirectoryExists($target);

        foreach ($catalog as $i => [$name, $description, $price, $category, $list]) {
            $source = public_path("client/img/product/$i.jpg");
            if (File::exists($source) && !File::exists("$target/$i.jpg")) {
                File::copy($source, "$target/$i.jpg");
            }

            product::firstOrCreate(
                ['SKU' => "DEMO-$i"],
                [
                    'image' => "$i.jpg",
                    'name' => $name,
                    'description' => $description,
                    'price' => $price,
                    'category_id' => $categories[$category]->id,
                    'product_list' => $list,
                ]
            );
        }

        if (!about_us::exists()) {
            about_us::create([
                'titre' => 'About this demo store',
                'sous_titre' => 'A shop by Imagin Creative',
                'image' => 'client/img/others/about.jpg',
                'description' => 'This store shows what an Imagin Creative online shop can do: a searchable catalog, a cart, a wish list, customer accounts, card and PayPal checkout, and an admin area for products and orders. The products are examples and payments are simulated. Edit this text from the admin area.',
            ]);
        }

        if (!contact::exists()) {
            contact::create([
                'adresse' => 'Bureaux Ibn Yassin, Avenue Lalla Hasnae, Fes 30050, Morocco',
                'number' => '+212 600 000 000',
                'email' => 'contact@example.com',
            ]);
        }
    }
}
