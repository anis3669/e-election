#!/bin/sh
set -e
cd /var/www/html

# Render (and most PaaS hosts) tell the container which port to listen on.
: "${PORT:=8080}"
sed -ri "s/^Listen .*/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/*.conf

if [ -z "$APP_KEY" ]; then
    echo "ERROR: APP_KEY is not set. Generate one with: php artisan key:generate --show" >&2
    exit 1
fi

# Zero-setup mode: a throwaway SQLite file (the demo re-seeds on every start).
if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
    export DB_CONNECTION=sqlite
    export DB_DATABASE="${DB_DATABASE:-/tmp/database.sqlite}"
    touch "$DB_DATABASE"
    chown www-data:www-data "$DB_DATABASE"
fi

# Run artisan as www-data so cache/log files stay writable by Apache.
artisan() { runuser -u www-data -- php artisan "$@"; }

artisan config:cache
artisan route:cache
artisan view:cache

if [ "${DEMO_MODE:-false}" = "true" ]; then
    echo "DEMO_MODE: rebuilding schema and demo data"
    artisan migrate:fresh --seed --force
else
    artisan migrate --force
fi

exec "$@"
