#!/usr/bin/env bash
set -e

export PORT="${PORT:-7860}"

mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache

if [ -n "${DB_HOST:-}" ]; then
    php artisan migrate --force || true

    USER_COUNT=$(php -r '
    require "vendor/autoload.php";
    $app = require "bootstrap/app.php";
    $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
    echo App\Models\User::count();
    ' 2>/dev/null || echo "0")

    if [ "$USER_COUNT" = "0" ]; then
        php artisan db:seed --force || true
    fi
fi

php artisan config:clear || true
if [ -n "${APP_KEY:-}" ]; then
    php artisan config:cache || true
    php artisan route:cache || true
    php artisan view:cache || true
fi

exec apache2-foreground
