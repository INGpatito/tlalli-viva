#!/bin/sh
set -e

PORT="${PORT:-10000}"

sed -ri "s/^Listen [0-9]+/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

if [ "${AUTO_INIT_DB:-false}" = "true" ] && { [ -n "${DATABASE_URL:-}" ] || [ -n "${MYSQL_URL:-}" ] || [ -n "${DB_HOST:-}" ]; }; then
    php /var/www/html/database/init_db.php || echo "Aviso: init_db falló (se continuará iniciando Apache)"
fi

exec apache2-foreground
