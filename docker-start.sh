#!/bin/sh
set -e
php artisan migrate --force
php artisan config:cache
php artisan view:cache
chown -R www-data:www-data storage bootstrap/cache
exec apache2-foreground
