#!/bin/sh
set -e
cd /var/www/html
mkdir -p storage/framework/{cache,sessions,views} storage/logs bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
if [ "${RUN_MIGRATIONS:-true}" = "true" ]; then php artisan migrate --force; fi
if [ "${APP_ENV}" = "production" ]; then php artisan config:cache && php artisan route:cache && php artisan view:cache; fi
exec "$@"
