#!/bin/sh
set -eu

export JANZU_DB_HOST="${JANZU_DB_HOST:-${MYSQLHOST:-mysql}}"
export JANZU_DB_PORT="${JANZU_DB_PORT:-${MYSQLPORT:-3306}}"
export JANZU_DB_NAME="${JANZU_DB_NAME:-${MYSQLDATABASE:-${MYSQL_DATABASE:-janzu}}}"
export JANZU_DB_USER="${JANZU_DB_USER:-${MYSQLUSER:-root}}"
export JANZU_DB_PASS="${JANZU_DB_PASS:-${MYSQLPASSWORD:-${MYSQL_ROOT_PASSWORD:-}}}"
export JANZU_UPLOAD_DIR="${JANZU_UPLOAD_DIR:-/data/janzu/uploads}"

mkdir -p "$JANZU_UPLOAD_DIR"
chown -R www-data:www-data /data/janzu

# Apache debe estar disponible de inmediato para que Railway complete su
# healthcheck. La inicialización es idempotente y corre aparte del servidor.
/usr/local/bin/janzu-db-init </dev/null &

exec apache2-foreground
