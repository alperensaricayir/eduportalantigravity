#!/bin/bash
set -e

echo "==> Setting up environment for SQLite..."

# Write .env file from Docker environment variables
cat > /var/www/html/.env <<EOF
APP_NAME=${APP_NAME:-3SPORTAL}
APP_ENV=${APP_ENV:-local}
APP_KEY=
APP_DEBUG=${APP_DEBUG:-true}
APP_URL=${APP_URL:-http://localhost:8000}

LOG_CHANNEL=stderr
LOG_LEVEL=debug

DB_CONNECTION=${DB_CONNECTION:-sqlite}
DB_DATABASE=${DB_DATABASE:-/var/www/html/database/database.sqlite}

CACHE_DRIVER=file
FILESYSTEM_DISK=public
QUEUE_CONNECTION=sync
SESSION_DRIVER=file
SESSION_LIFETIME=120
EOF

# Ensure the SQLite file exists and has correct permissions
touch /var/www/html/database/database.sqlite
chown www-data:www-data /var/www/html/database/database.sqlite


echo "==> Generating app key..."
cd /var/www/html
php artisan key:generate --force

echo "==> Running package discovery..."
php artisan package:discover --ansi 2>/dev/null || true

echo "==> Running migrations..."
php artisan migrate --force --seed

echo "==> Clearing caches..."
php artisan config:clear
php artisan route:clear
php artisan view:clear 2>/dev/null || true

echo "==> Creating storage symlink..."
php artisan storage:link --force 2>/dev/null || true

echo "==> Fixing permissions..."
chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache

echo "==> Starting Apache..."
exec "$@"
