#!/usr/bin/env bash
set -e

PORT="${PORT:-8080}"

# Configure Apache to listen on dynamic PORT injected by Railway / Render
sed -i "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -i "s/:80/:${PORT}/g" /etc/apache2/sites-available/000-default.conf

# Clear stale caches
php artisan config:clear || true
php artisan route:clear || true
php artisan view:clear || true

# Ensure APP_KEY exists if not set via env
if [ -z "${APP_KEY}" ] && [ ! -f .env ]; then
    cp .env.example .env || true
    php artisan key:generate --force || true
fi

# Run migrations and initial seed if database is empty
php artisan migrate --force

USER_COUNT=$(php -r "require 'vendor/autoload.php'; \$app = require 'bootstrap/app.php'; \$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap(); echo App\Models\User::count();" 2>/dev/null || echo "0")
if [ "$USER_COUNT" = "0" ]; then
    php artisan db:seed --force
    php artisan db:seed --class=GlobalTradeSeeder --force
fi

# Start Apache
exec apache2-foreground
