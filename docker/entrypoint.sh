#!/bin/sh
set -e

PORT="${PORT:-10000}"
export PORT

echo "[entrypoint] Starting Capital Uncia on port ${PORT} (APP_ENV=${APP_ENV:-production})"

# Render (and Compose) mounts the application at /var/www/html; make sure the
# writable directories exist with the right ownership before Laravel boots.
mkdir -p \
    /var/www/html/storage/app/public \
    /var/www/html/storage/framework/cache/data \
    /var/www/html/storage/framework/sessions \
    /var/www/html/storage/framework/views \
    /var/www/html/storage/logs \
    /var/www/html/bootstrap/cache

chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
chmod -R ug+rwX /var/www/html/storage /var/www/html/bootstrap/cache

# Nginx listens on the dynamic $PORT injected by Render.
envsubst '${PORT}' < /etc/nginx/templates/default.conf.template > /etc/nginx/http.d/default.conf

# Storage symlink (public/ is root-owned in the image) and framework caches.
php artisan storage:link >/dev/null 2>&1 || true

# Running migrations is safe even when the schema was imported from a .sql
# dump: every migration checks Schema::hasTable() before creating a table.
su-exec www-data php artisan migrate --force --no-interaction \
    || echo "[entrypoint] WARN: migrate failed (check DB_* variables)."

# Crea el usuario administrador y el token demo de la API. Es idempotente:
# no cambia la contraseña ni duplica el token en reinicios posteriores.
su-exec www-data php artisan db:seed --class=AdminUserSeeder --force --no-interaction \
    || echo "[entrypoint] WARN: AdminUserSeeder failed."

su-exec www-data php artisan config:cache
su-exec www-data php artisan route:cache || su-exec www-data php artisan route:clear
su-exec www-data php artisan view:cache

php-fpm -D

exec nginx -g 'daemon off;'
