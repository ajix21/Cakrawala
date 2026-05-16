#!/bin/sh
set -e

if [ -z "$APP_KEY" ]; then
    echo "ERROR: APP_KEY tidak di-set di .env"
    echo "Generate: docker run --rm php:8.2-cli php -r \"echo 'base64:'.base64_encode(random_bytes(32)).PHP_EOL;\""
    exit 1
fi

echo "[entrypoint] Running migrations..."
php artisan migrate --force

SEED_FLAG="/var/www/html/storage/app/.db_seeded"
if [ ! -f "$SEED_FLAG" ]; then
    echo "[entrypoint] Deploy pertama — menjalankan seeders..."
    mkdir -p /var/www/html/storage/app
    php artisan db:seed --force
    touch "$SEED_FLAG"
else
    echo "[entrypoint] Seeders sudah pernah jalan, dilewati."
fi

echo "[entrypoint] Caching config/routes/views..."
php artisan optimize

echo "[entrypoint] Membuat storage symlink..."
mkdir -p /var/www/html/storage/app/public
php artisan storage:link --force 2>/dev/null || true

echo "[entrypoint] Memulai PHP-FPM..."
exec "$@"
