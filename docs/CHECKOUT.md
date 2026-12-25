# Cart and order lifecycle

[Storefront guide](../README.md) · [Migration](../database/migrations/2026_12_19_000000_scope_carts_and_guest_orders_to_session.php) · [Feature tests](../tests/Feature/CartSessionTest.php)

## Who can see a basket or order?

[CartSession](../app/Support/CartSession.php) creates a random UUID in Laravel's session. The browser does not supply a cart key in requests. A [cart item](../app/Models/cart_item.php) receives the key when created, and the model filters reads to this key. The same filter applies to header counts, quantity updates, removals and checkout. The key stays out of JSON responses.

A session ID change at login preserves the basket. Logout invalidates the session. Different devices have separate baskets even when signed in to the same account. Expired sessions leave inactive rows behind. A retention and cleanup policy is still needed.

The [checkout model](../app/Models/checkout.php) uses a separate shopper query so the admin area can still manage orders. Signed-in customers can access orders linked to their user ID. Guests can view an unclaimed order within the session that placed it. Login can attach an unclaimed order only when both the session and the customer's email match.

## From product to order

1. The storefront posts to `/insert-Poduct/{productId}`. The historical spelling is retained for existing clients. Repeated additions increment a row in the current basket.
2. `GET /cart` with a JSON Accept header returns `products`. Quantity updates use the row ID and require a positive integer. Decrementing a quantity of one removes the row.
3. `POST /checkout` validates the name, email, optional address fields and method (`card` or `paypal`). A visibly incomplete credential pair stops the request before creating an order. An empty basket returns 422.
4. A database transaction reads the active basket with a write lock where supported, creates a pending checkout, snapshots the items and removes just those rows. External payment steps happen after commit. An interrupted payment can therefore leave a pending order with an empty basket.
5. With provider credentials blank, the card path simulates success without requesting card details. Demo PayPal returns to the shop with a matching simulated order token. The legacy `POST /checkout/{id}/paid` route reports the recorded state and returns 409 if unconfirmed. It cannot set that state.

## Upgrading an existing shop

- Back up the database and uploaded files. Rehearse the migration on a copy. Keep the shop out of service while switching between versions because the old application reads the entire cart table.
- Run `php artisan migrate:status`, review the pending migrations and run `php artisan migrate` on the intended database. The migration adds nullable, indexed `cart_key` columns to `cart_items` and `checkouts`.
- Earlier basket rows and unclaimed guest orders have no reliable session owner. They stay stored with a null key. Existing customer orders remain accessible through their user ID. Avoid assigning unknown rows to the next visitor.
- Check two separate sessions, the admin list and a customer order before restoring access. If rollback is needed, keep the site offline and restore a consistent application and database snapshot. Dropping the key columns loses the new ownership information.

## Provider limitations

Use the no-credential demo to evaluate the store. The automated suite covers demo flows and a mocked denied capture. No end-to-end provider certification is implied. Before real use, implement and test provider authentication, server-side payment verification, amount and currency checks, idempotent retries, cancellation and recovery of pending orders. A browser return or order page alone is insufficient proof of payment. Confirmation email delivery is also outside the current checkout flow.
