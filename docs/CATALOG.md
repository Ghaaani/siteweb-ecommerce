# Search, sort and share a collection

Open **Shop** and choose a category. Type part of a name or description, then sort by price or name. **All products** removes just the category. **Clear filters** removes the search, category and ordering together. No matches and an unstocked shop show different messages.

## Try the seeded catalog

1. Start with the eight demo products. Select **Lamps** and search for `demo`.
2. Choose **Price · high to low**. The visible product numbers should be 7, 4 and 1.
3. Copy the URL into a new tab. The same three products should appear in that order. The URL contains the query, so keep personal details out of searches you share.
4. Select **All products**. Eight products should reappear with number 8 first. Clear filters to restore the initial order. Try again with JavaScript disabled, pressing **Apply** after each change.

## Maintenance

The browser submits a GET to `/shop`. The optional fields are `q` (up to 150 characters), `category` (a positive integer) and `sort` (`default`, `price-asc`, `price-desc`, `name`). Equal prices and names fall back to ascending product ID. The search compares literal substrings with Unicode case folding in PHP. This keeps the small demo portable between SQLite and MySQL. Revisit pagination and database search for a large inventory.

The controller returns JSON to JSON clients, the grid fragment to the live toolbar and the complete page to ordinary requests. All three share the same query. The live toolbar cancels older requests so a slow result cannot replace a newer choice. It falls back to a normal page request on failure. The cart and payment flow are independent of this filter state.

[Shop API](https://github.com/dazkok/shop-api) and [Ecommerce Storefront Admin](https://github.com/Rhed-Dev/ecommerce-storefront-admin) were reference projects for the catalog and cart boundaries. This store uses one Blade card for both first load and live results, keeping prices, badges and purchase actions consistent.
