#!/usr/bin/env bash
set -e

PORT="${PORT:-8080}"

# Configure Apache to listen on dynamic PORT injected by Railway / Render (idempotent across restarts)
printf "Listen %s\n" "${PORT}" > /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:[0-9]*>/<VirtualHost *:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

# Build .env automatically so Railway works with zero manual env setup
if [ ! -f .env ]; then
    cp .env.example .env || touch .env
fi

set_env() {
    local key="$1"
    local val="$2"
    if grep -q "^${key}=" .env; then
        sed -i "s|^${key}=.*|${key}=${val}|g" .env
    else
        echo "${key}=${val}" >> .env
    fi
}

set_env "APP_ENV" "${APP_ENV:-production}"
set_env "APP_DEBUG" "${APP_DEBUG:-false}"
set_env "SESSION_DRIVER" "${SESSION_DRIVER:-database}"
set_env "CACHE_STORE" "${CACHE_STORE:-database}"

# Auto-detect Railway MySQL / Render TiDB Cloud / Postgres / fallback to SQLite
if [ -n "${MYSQLHOST}" ] || [ -n "${MYSQL_HOST}" ]; then
    set_env "DB_CONNECTION" "mysql"
    set_env "DB_HOST" "${MYSQLHOST:-$MYSQL_HOST}"
    set_env "DB_PORT" "${MYSQLPORT:-${MYSQL_PORT:-3306}}"
    set_env "DB_DATABASE" "${MYSQLDATABASE:-${MYSQL_DATABASE:-railway}}"
    set_env "DB_USERNAME" "${MYSQLUSER:-${MYSQL_USER:-root}}"
    set_env "DB_PASSWORD" "${MYSQLPASSWORD:-${MYSQL_PASSWORD:-}}"
elif [ -n "${DB_HOST}" ] && [ "${DB_HOST}" != "127.0.0.1" ]; then
    set_env "DB_CONNECTION" "${DB_CONNECTION:-mysql}"
    set_env "DB_HOST" "${DB_HOST}"
    set_env "DB_PORT" "${DB_PORT:-3306}"
    set_env "DB_DATABASE" "${DB_DATABASE:-cargotrace_db}"
    set_env "DB_USERNAME" "${DB_USERNAME:-root}"
    set_env "DB_PASSWORD" "${DB_PASSWORD:-}"
    # Auto-enable SSL CA for TiDB Cloud (port 4000 or tidbcloud.com)
    if [ "${DB_PORT:-}" = "4000" ] || echo "${DB_HOST}" | grep -q "tidbcloud"; then
        set_env "MYSQL_ATTR_SSL_CA" "${MYSQL_ATTR_SSL_CA:-/etc/ssl/certs/ca-certificates.crt}"
    elif [ -n "${MYSQL_ATTR_SSL_CA:-}" ]; then
        set_env "MYSQL_ATTR_SSL_CA" "${MYSQL_ATTR_SSL_CA}"
    fi
elif [ -n "${DATABASE_URL}" ]; then
    if echo "${DATABASE_URL}" | grep -q "^postgres"; then
        set_env "DB_CONNECTION" "pgsql"
    else
        set_env "DB_CONNECTION" "mysql"
    fi
    set_env "DB_URL" "${DATABASE_URL}"
elif [ "${DB_CONNECTION:-}" != "mysql" ] && [ "${DB_CONNECTION:-}" != "pgsql" ]; then
    mkdir -p database
    touch database/database.sqlite
    chown www-data:www-data database/database.sqlite
    chmod 664 database/database.sqlite
    set_env "DB_CONNECTION" "sqlite"
    set_env "DB_DATABASE" "/var/www/html/database/database.sqlite"
fi

if [ -n "${APP_KEY}" ]; then
    set_env "APP_KEY" "${APP_KEY}"
elif ! grep -q "^APP_KEY=base64:" .env; then
    php artisan key:generate --force
fi

# Clear stale caches
php artisan config:clear || true
php artisan route:clear || true
php artisan view:clear || true

# Run migrations and initial seed if database is empty
php artisan migrate --force

USER_COUNT=$(php -r "require 'vendor/autoload.php'; \$app = require 'bootstrap/app.php'; \$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap(); echo App\Models\User::count();" 2>/dev/null || echo "0")
if [ "$USER_COUNT" = "0" ]; then
    php artisan db:seed --force
    php artisan db:seed --class=GlobalTradeSeeder --force
fi

# Ensure Apache (www-data) owns all writable directories AFTER artisan commands
mkdir -p storage/framework/sessions storage/framework/views storage/framework/cache storage/logs bootstrap/cache database
chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache /var/www/html/database
chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache /var/www/html/database

# Start Apache
exec apache2-foreground
