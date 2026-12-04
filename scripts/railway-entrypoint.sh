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

if [ -z "$JANZU_DB_PASS" ]; then
    echo "Falta configurar la contraseña del servicio MySQL de JANZU." >&2
    exit 1
fi

credentials_file="$(mktemp)"
trap 'rm -f "$credentials_file"' EXIT HUP INT TERM
chmod 600 "$credentials_file"
printf '[client]\nhost=%s\nport=%s\nuser=%s\npassword=%s\n' \
    "$JANZU_DB_HOST" "$JANZU_DB_PORT" "$JANZU_DB_USER" "$JANZU_DB_PASS" > "$credentials_file"

connected=0
attempt=1
while [ "$attempt" -le 60 ]; do
    if mariadb --defaults-extra-file="$credentials_file" "$JANZU_DB_NAME" -e 'SELECT 1' >/dev/null 2>&1; then
        connected=1
        break
    fi
    sleep 2
    attempt=$((attempt + 1))
done

if [ "$connected" -ne 1 ]; then
    echo "MySQL no estuvo disponible después de 120 segundos." >&2
    exit 1
fi

# El esquema usa CREATE TABLE IF NOT EXISTS e INSERT IGNORE: los reinicios y
# despliegues no sustituyen pedidos, cuentas ni cambios posteriores del catálogo.
mariadb --defaults-extra-file="$credentials_file" "$JANZU_DB_NAME" < /var/www/html/database/janzu.sql
php /var/www/html/scripts/railway-bootstrap-admin.php

rm -f "$credentials_file"
trap - EXIT HUP INT TERM
exec apache2-foreground
