#!/bin/bash
set -e

echo "==> Waiting for MySQL to be ready..."
until php -r "
  try {
    \$pdo = new PDO(
      'mysql:host=' . getenv('DB_HOST') . ';port=' . getenv('DB_PORT') . ';dbname=' . getenv('DB_DATABASE'),
      getenv('DB_USERNAME'),
      getenv('DB_PASSWORD')
    );
    echo 'connected';
  } catch (Exception \$e) {
    exit(1);
  }
" 2>/dev/null | grep -q 'connected'; do
  echo "   MySQL not ready yet, retrying in 3s..."
  sleep 3
done
echo "==> MySQL is ready!"

# Write .env file from Docker environment variables
cat > /var/www/html/.env <<EOF
APP_NAME=${APP_NAME:-EgitimPortalim}
APP_ENV=${APP_ENV:-local}
APP_KEY=
APP_DEBUG=${APP_DEBUG:-true}
APP_URL=${APP_URL:-http://localhost:8000}

LOG_CHANNEL=stderr
LOG_LEVEL=debug

DB_CONNECTION=${DB_CONNECTION:-mysql}
DB_HOST=${DB_HOST:-db}
DB_PORT=${DB_PORT:-3306}
DB_DATABASE=${DB_DATABASE:-egitimportalim}
DB_USERNAME=${DB_USERNAME:-egitim}
DB_PASSWORD=${DB_PASSWORD:-secret}

CACHE_DRIVER=file
FILESYSTEM_DISK=public
QUEUE_CONNECTION=sync
SESSION_DRIVER=file
SESSION_LIFETIME=120
EOF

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
