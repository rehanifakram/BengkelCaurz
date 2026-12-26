#!/bin/sh
set -e

export DB_CONNECTION="${DB_CONNECTION:-mysql}"

mkdir -p storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache

echo "[BengkelCaurz] Database connection: $DB_CONNECTION"

# Wait until the MySQL service accepts connections before running migrations.
if [ "$DB_CONNECTION" = "mysql" ]; then
    ATTEMPTS=0
    until php -r 'try { new PDO("mysql:host=".getenv("DB_HOST").";port=".(getenv("DB_PORT") ?: "3306").";dbname=".getenv("DB_DATABASE"), getenv("DB_USERNAME"), getenv("DB_PASSWORD"), [PDO::ATTR_TIMEOUT => 3]); exit(0); } catch (Throwable $e) { fwrite(STDERR, $e->getMessage().PHP_EOL); exit(1); }' 2>/dev/null; do
        ATTEMPTS=$((ATTEMPTS + 1))
        if [ "$ATTEMPTS" -ge 30 ]; then
            echo "[BengkelCaurz] MySQL is not reachable after 30 attempts, aborting." >&2
            exit 1
        fi
        echo "[BengkelCaurz] Waiting for MySQL... (attempt $ATTEMPTS)"
        sleep 2
    done
fi

php artisan migrate --force --no-interaction

# Seed demo accounts & sample data only when the database is empty.
if [ "$DB_CONNECTION" = "mysql" ]; then
    USERS="$(php -r 'try { $p = new PDO("mysql:host=".getenv("DB_HOST").";port=".(getenv("DB_PORT") ?: "3306").";dbname=".getenv("DB_DATABASE"), getenv("DB_USERNAME"), getenv("DB_PASSWORD")); echo (int) $p->query("SELECT COUNT(*) FROM users")->fetchColumn(); } catch (Throwable $e) { echo 0; }' 2>/dev/null || echo 0)"
else
    DB_PATH="${DB_DATABASE:-/data/database.sqlite}"
    mkdir -p "$(dirname "$DB_PATH")"
    touch "$DB_PATH"
    export DB_DATABASE="$DB_PATH"
    USERS="$(php -r 'try { $p = new PDO("sqlite:" . getenv("DB_DATABASE")); echo (int) $p->query("SELECT COUNT(*) FROM users")->fetchColumn(); } catch (Throwable $e) { echo 0; }' 2>/dev/null || echo 0)"
fi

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
