#!/bin/sh
set -eu

# Preserve a supplied key; otherwise persist a local key across container rebuilds.
if [ -z "${APP_KEY:-}" ]; then
    key_file="/var/www/storage/app/.docker-app-key"
    if [ ! -s "$key_file" ]; then
        (umask 077; php -r 'echo "base64:".base64_encode(random_bytes(32));' > "$key_file")
    fi
    APP_KEY="$(cat "$key_file")"
    export APP_KEY
fi

# The source tree is bind-mounted in development while vendor has its own volume.
# This keeps dependencies current without requiring PHP or Composer on the host.
composer install --no-interaction --prefer-dist

php artisan migrate --force --no-interaction

exec "$@"
