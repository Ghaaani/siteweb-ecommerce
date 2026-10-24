#!/bin/sh
# Builds the static GitHub Pages demo into docs/ (no MySQL needed, your .env is not touched).
# Usage: sh scripts/build-static.sh        (requires php, composer install already done, python3)
set -e
cd "$(dirname "$0")/.."

PORT="${STATIC_PORT:-8790}"
export STATIC_PORT="$PORT"
export STATIC_DB="$(mktemp -d)/demo.sqlite"
export BASE_PATH="${BASE_PATH:-/siteweb-ecommerce}"
touch "$STATIC_DB"

export APP_KEY="$(php artisan key:generate --show)"
export APP_ENV=local APP_DEBUG=false FORCE_HTTPS=false
export DB_CONNECTION=sqlite DB_DATABASE="$STATIC_DB"
unset DB_HOST DB_PORT DB_USERNAME DB_PASSWORD DB_URL DATABASE_URL ADMIN_EMAIL ADMIN_PASSWORD

php artisan migrate --force -q
php artisan db:seed --force -q

php artisan serve --host=127.0.0.1 --port="$PORT" >/dev/null 2>&1 &
SERVER_PID=$!
trap 'kill $SERVER_PID 2>/dev/null || true' EXIT
sleep 3

python3 scripts/build_static.py
echo "Static site written to docs/"
