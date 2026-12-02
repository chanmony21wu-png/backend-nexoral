#!/usr/bin/env bash
set -e

# Render tells us which port to listen on
PORT="${PORT:-10000}"
sed -i "s/Listen 80/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

cd /var/www/html

# 1. create / update the database tables (safe to run on every start)
php artisan migrate --force

# 2. the first products (only fills an EMPTY products table)
php artisan db:seed --class=ProductSeeder --force

# 3. the admin account from ADMIN_EMAIL and ADMIN_PASSWORD (skipped if they are not set)
php artisan admin:make || true

# 4. picture link + speed
php artisan storage:link || true
php artisan config:cache
php artisan route:cache
php artisan view:cache

exec apache2-foreground