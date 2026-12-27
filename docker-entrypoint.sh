#!/usr/bin/env bash
set -e

PORT="${PORT:-8000}"

# Configure Apache to listen on the platform-assigned PORT
sed -i "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

# Ensure .env exists for local/container fallback
if [ ! -f .env ] && [ -f .env.example ]; then
    cp .env.example .env
fi

# Ensure SQLite database file exists if using sqlite
if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
    mkdir -p database
    touch database/database.sqlite
    chown -R www-data:www-data database
fi

# Generate APP_KEY only if not provided via environment variables
if [ -z "${APP_KEY:-}" ]; then
    php artisan key:generate --force
fi

php artisan storage:link || true
php artisan migrate --force

# Seed initial demo data if users table is empty
USER_COUNT=$(php -r "require 'vendor/autoload.php'; \$app = require 'bootstrap/app.php'; \$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap(); echo \App\Models\User::count();" 2>/dev/null || echo "0")
if [ "${USER_COUNT:-0}" = "0" ]; then
    php artisan db:seed --force || true
fi

php artisan config:cache
php artisan route:cache
php artisan view:cache

chown -R www-data:www-data storage bootstrap/cache

exec apache2-foreground
