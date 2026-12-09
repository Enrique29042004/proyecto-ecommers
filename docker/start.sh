#!/bin/sh
# Arranque del contenedor en Railway: prepara storage, migra la BD y levanta Apache.
set -e

# Railway inyecta PORT; Apache debe escuchar en ese puerto
PORT="${PORT:-8080}"
sed -ri "s/Listen 80/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

# Carpetas de storage (si se monta un volumen en /var/www/html/storage llega vacío)
mkdir -p storage/app/public storage/app/private storage/framework/cache/data \
         storage/framework/sessions storage/framework/views storage/logs bootstrap/cache

php artisan storage:link --force || true

# Migraciones en cada despliegue; seeders solo si RUN_SEEDERS=true (DatabaseSeeder no duplica datos)
php artisan migrate --force
if [ "${RUN_SEEDERS:-false}" = "true" ]; then
    php artisan db:seed --force
fi

php artisan config:cache
php artisan route:cache
php artisan view:cache

chown -R www-data:www-data storage bootstrap/cache

exec apache2-foreground
