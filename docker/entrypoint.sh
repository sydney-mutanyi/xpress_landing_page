#!/bin/sh
set -e

cd /var/www/html

# Copy .env.example → .env if no .env exists (first run)
if [ ! -f .env ]; then
    cp .env.example .env
    # A key given in the environment wins; only make one when there is none
    if [ -z "${APP_KEY}" ]; then
        php artisan key:generate --force
    fi
fi

# Ensure SQLite DB file exists if using sqlite
if [ "${DB_CONNECTION}" = "sqlite" ] || [ -z "${DB_CONNECTION}" ]; then
    touch "${DB_DATABASE:-database/database.sqlite}"
fi

# If MySQL is configured, ensure connection is ready before migrating
if [ "${DB_CONNECTION}" = "mysql" ]; then
    echo "Checking MySQL connection at ${DB_HOST}:${DB_PORT:-3306}..."
    until php -r "
        try {
            new PDO(
                'mysql:host=' . getenv('DB_HOST') . ';port=' . (getenv('DB_PORT') ?: 3306) . ';dbname=' . getenv('DB_DATABASE'),
                getenv('DB_USERNAME'),
                getenv('DB_PASSWORD'),
                [PDO::ATTR_TIMEOUT => 2]
            );
            exit(0);
        } catch (Exception \$e) {
            exit(1);
        }
    " 2>/dev/null; do
        echo "Waiting for MySQL to accept connections..."
        sleep 2
    done
    echo "MySQL connection ready."
fi

# Run migrations
php artisan migrate --force

# Cache config, routes, and views for performance
php artisan config:cache
php artisan route:cache
php artisan view:cache

# The commands above ran as root: hand everything the web server writes to back to it
chown -R www-data:www-data storage bootstrap/cache database

# Create supervisor log dir
mkdir -p /var/log/supervisor

exec "$@"
