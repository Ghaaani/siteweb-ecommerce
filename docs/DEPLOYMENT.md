# Running a demonstration with Docker and Railway

[Local setup](../README.md) · [Dockerfile](../Dockerfile) · [Container startup](../docker/start.sh) · [Schema upgrade](CHECKOUT.md#upgrading-an-existing-shop)

The Laravel app needs PHP, a writable storage area and a database. A static GitHub Pages preview cannot run the shopping or admin routes. The supplied container uses PHP 8.3, Apache and MySQL. Use a separate demo database without personal data or live payment keys.

## Configure the service

1. Create a web service from this repository using the Dockerfile. Add a separate MySQL service. Check the deployment branch before enabling automatic builds.
2. Generate a key once with `php artisan key:generate --show` in the local project. Keep it in the hosting service's variables, preserve it on redeploys and keep it out of Git and build logs.
3. Give the web service a public HTTPS domain and set the URL and database variables below. For Railway, the examples assume the database service is named `MySQL`.
4. Provide persistent storage for uploads at `/var/www/html/storage/app/public`. File sessions also need persistence or a shared session backend for continuity across restarts or multiple instances.

| Variable | Demo service value |
| --- | --- |
| `APP_KEY` | Stable generated key |
| `APP_ENV`, `APP_DEBUG`, `FORCE_HTTPS` | `production`, `false`, `true` for a public HTTPS demo |
| `APP_URL` | The complete public HTTPS URL |
| `DB_CONNECTION` | `mysql` |
| `DB_HOST`, `DB_PORT` | `${{MySQL.MYSQLHOST}}`, `${{MySQL.MYSQLPORT}}` |
| `DB_DATABASE` | `${{MySQL.MYSQLDATABASE}}` |
| `DB_USERNAME`, `DB_PASSWORD` | `${{MySQL.MYSQLUSER}}`, `${{MySQL.MYSQLPASSWORD}}` |
| `ADMIN_EMAIL`, `ADMIN_PASSWORD` | Optional, supply both together using a unique account |
| `STRIPE_KEY`, `STRIPE_PUBLISHABLE`, `PAYPAL_CLIENT_ID`, `PAYPAL_CLIENT_SECRET` | Leave blank for simulated checkout |

## Understand startup before deploying

The entrypoint configures Apache's port, waits for migrations to succeed, runs `db:seed --force`, attempts to link public storage and starts Apache. A redeploy can restore deleted demo products and reset the configured administrator password. Review the seeder and the migration plan before pointing the container at an existing database.

After startup, check `/shop` for images, add a product, verify isolation in another browser session and try one demo order. Verify that the admin area redirects guests to login. Missing product images usually indicate an absent storage link or an empty volume. On database errors, inspect the service references and migration log before retrying. The application container does not build the Vite assets. Include a build stage if your changes depend on that bundle.
