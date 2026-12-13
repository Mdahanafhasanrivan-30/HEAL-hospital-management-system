#!/bin/sh
# Container start-up: listen on the platform's port, prepare Laravel, start Apache.
set -e

PORT="${PORT:-10000}"

# APP_KEY: Render's "generateValue" gives a plain base64 string, Laravel expects
# the "base64:" prefix. For local runs without a key, create a temporary one.
if [ -z "${APP_KEY}" ]; then
    APP_KEY="$(php artisan key:generate --show --no-ansi)"
    echo "APP_KEY was not set; using a temporary key for this run."
elif [ "${APP_KEY#base64:}" = "${APP_KEY}" ] && [ "${#APP_KEY}" -ne 32 ]; then
    APP_KEY="base64:${APP_KEY}"
fi
export APP_KEY
sed -i "s/^Listen .*/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:[0-9]*>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

php artisan storage:link --force || true
php artisan migrate --force

# Load demo accounts and sample data (safe to run on every start)
if [ "${SEED_DEMO_DATA:-true}" = "true" ]; then
    php artisan db:seed --class=DemoDataSeeder --force
fi

php artisan config:cache
php artisan route:cache
php artisan view:cache

chown -R www-data:www-data storage bootstrap/cache

exec apache2-foreground
