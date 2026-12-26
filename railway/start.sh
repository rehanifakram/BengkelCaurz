#!/bin/sh
set -e

DATA_DIR="${DATA_DIR:-/data}"
DB_PATH="${DB_DATABASE:-$DATA_DIR/database.sqlite}"

mkdir -p "$(dirname "$DB_PATH")" \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache

touch "$DB_PATH"

export DB_CONNECTION="${DB_CONNECTION:-sqlite}"
export DB_DATABASE="$DB_PATH"

echo "[BengkelCaurz] Preparing SQLite database at $DB_PATH"
php artisan migrate --force --no-interaction

# Seed demo accounts & sample data only when the database is empty.
USERS="$(php -r '$p = new PDO("sqlite:" . getenv("DB_DATABASE")); echo (int) $p->query("SELECT COUNT(*) FROM users")->fetchColumn();' 2>/dev/null || echo 0)"
if [ "$USERS" -eq 0 ]; then
    echo "[BengkelCaurz] Seeding initial demo data"
    php artisan db:seed --force --no-interaction
else
    echo "[BengkelCaurz] Existing data found ($USERS users), skipping seed"
fi

php artisan optimize:clear >/dev/null 2>&1 || true
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "[BengkelCaurz] Starting HTTP server on port ${PORT:-8000}"
exec php artisan serve --host=0.0.0.0 --port="${PORT:-8000}"
