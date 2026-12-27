# Laravel storefront

![Home page of the store on a computer](docs/screenshots/home.webp)

First published in April 2024 as a final-year project, redesigned in December 2026.

A demo store with a searchable catalog, product pages, wishlist, cart, checkout and an administration area. Customers can register and view their orders. Administrators manage products, categories, store information and order status.

**Use fictional customer details and leave payment credentials blank for the demo.** Orders, contact messages and newsletter signups are saved in the database. Simulated payments move no money. The provider integrations need further work before accepting real payments.

[Catalog guide](docs/CATALOG.md) · [Product goals](PRODUCT.md) · [Visual design](DESIGN.md) · [Cart and order lifecycle](docs/CHECKOUT.md) · [Docker and Railway](docs/DEPLOYMENT.md)

## Screenshots

| Catalog | Product |
| --- | --- |
| ![Catalog with search, category and sorting](docs/screenshots/shop.webp) | ![Product page with quantity and add to cart](docs/screenshots/product.webp) |
| **Checkout** | **Admin area** |
| ![Checkout with billing details and order total](docs/screenshots/checkout.webp) | ![Admin area with the product list](docs/screenshots/admin.webp) |

![Home, product and cart on a phone](docs/screenshots/phone.webp)

## Start a local demo

Use PHP 8.2 or 8.3 with PDO SQLite, GD, DOM, mbstring, cURL and ZIP, plus Composer 2. The Blade pages use assets in `public/`. To work on the Vite bundle, install Node.js and npm as well.

From a fresh checkout, install dependencies and create a local environment.

```sh
composer install
php -r "copy('.env.example', '.env'); touch('database/database.sqlite');"
php artisan key:generate
```

Edit `.env`. Set `DB_CONNECTION=sqlite` and remove the other `DB_*` lines so Laravel uses `database/database.sqlite`. For MySQL, create an empty database instead and set the connection values in `.env`. To try the admin area, supply a local `ADMIN_EMAIL` and a unique `ADMIN_PASSWORD` before seeding. With either setting blank, the seeder skips admin creation.

```sh
php artisan migrate
php artisan db:seed
php artisan storage:link
php artisan serve
```

Open [the local shop](http://127.0.0.1:8000/shop). There should be eight demo products in three categories. The products are fictional phones; replace them with real stock and photos.

## Explore the store

| Task | Page | Expected result |
| --- | --- | --- |
| Find a product | `/shop?q=silver&sort=price-desc` | Search, category and sort order survive a shared link |
| Build a basket | `/single_product`, `/cart` | Adding a product twice increases its quantity |
| Try checkout | `/checkout` | Demo card or PayPal flow creates an order and snapshots the lines |
| Review purchases | `/register`, `/login`, `/account` | Signed-in users see the orders linked to their account |
| Manage the store | `/products`, `/product_categories`, `/aboutus`, `/orders` | Admin login required |
| Get in touch | `/contact`, newsletter form on `/index` | Valid submissions are stored locally |

For a quick isolation check, open the storefront in a normal browser window and a separate private session. Add different products to each, then check out in one. The other basket should stay intact.

## Development

```sh
php artisan test
php artisan route:list
npm ci
npm run build
```

The [workflow](.github/workflows/storefront.yml) checks PHP 8.2 and 8.3 and builds the frontend assets. PHP tests use in-memory SQLite. The [cart tests](tests/Feature/CartSessionTest.php) use synthetic data and fake provider responses. Keep real credentials out of local test environments.

- [Web routes](routes/web.php) connect storefront and admin requests to [controllers](app/Http/Controllers/).
- [Blade views](resources/views/) render the pages. The [shop JavaScript](public/client/js/ecom-shop.js) handles cart actions.
- [Database migrations](database/migrations/) define the schema. [DatabaseSeeder](database/seeders/DatabaseSeeder.php) populates the demo.

## Before upgrading an existing installation

Read [the migration notes](docs/CHECKOUT.md#upgrading-an-existing-shop) first. The new version associates guest orders and carts with a browser session. It preserves earlier rows with unknown ownership and keeps them out of active baskets. The Docker startup script automatically runs migrations and seeders, so test against a copy of the database before redeploying.
