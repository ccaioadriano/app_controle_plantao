#!/bin/sh
set -e

# Seed public directory into shared volume (refresh on every deploy)
SEED="/opt/laravel-public-seed"
TARGET="/var/www/html/public"
if [ -d "$SEED" ]; then
    cp -a "$SEED"/. "$TARGET"/
fi

# Ensure SQLite database file exists
DB_FILE="/var/www/html/database/database.sqlite"
if [ ! -f "$DB_FILE" ]; then
    echo "plantoes: creating SQLite database"
    touch "$DB_FILE"
fi
chown www-data:www-data "$DB_FILE"

# Ensure storage directories exist and are writable
chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

# Run migrations
php artisan migrate --force

# Cache for production performance
php artisan config:cache
php artisan route:cache
php artisan view:cache

exec docker-php-entrypoint "$@"
