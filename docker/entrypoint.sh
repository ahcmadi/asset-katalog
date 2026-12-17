#!/bin/sh
set -e

mkdir -p /var/www/html/storage/framework/cache \
         /var/www/html/storage/framework/sessions \
         /var/www/html/storage/framework/views \
         /var/www/html/storage/logs \
         /var/www/html/bootstrap/cache

chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

if [ ! -f /var/www/html/.env ] && [ -f /var/www/html/.env.example ]; then
    cp /var/www/html/.env.example /var/www/html/.env
fi

if [ ! -f /var/www/html/vendor/autoload.php ] && [ -f /var/www/html/composer.json ]; then
    composer install --no-interaction --prefer-dist --optimize-autoloader
fi

if [ -f /var/www/html/.env ] && grep -q '^APP_KEY=$' /var/www/html/.env; then
    php artisan key:generate --force --no-interaction
fi

if [ ! -f /var/www/html/public/build/manifest.json ] && [ -f /var/www/html/package.json ]; then
    npm install --no-audit --no-fund
    npm run build
fi

exec "$@"
