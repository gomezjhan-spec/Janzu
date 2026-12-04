#!/bin/sh
set -eu

export JANZU_DB_HOST="${JANZU_DB_HOST:-${MYSQLHOST:-mysql}}"
export JANZU_DB_PORT="${JANZU_DB_PORT:-${MYSQLPORT:-3306}}"
export JANZU_DB_NAME="${JANZU_DB_NAME:-${MYSQLDATABASE:-${MYSQL_DATABASE:-janzu}}}"
export JANZU_DB_USER="${JANZU_DB_USER:-${MYSQLUSER:-root}}"
export JANZU_DB_PASS="${JANZU_DB_PASS:-${MYSQLPASSWORD:-${MYSQL_ROOT_PASSWORD:-}}}"

if [ -z "$JANZU_DB_PASS" ]; then
    echo "[JANZU] Falta configurar la contraseña del servicio MySQL." >&2
    exit 1
fi

case "$JANZU_DB_NAME" in
    *[!A-Za-z0-9_]*|'')
        echo "[JANZU] El nombre de la base de datos contiene caracteres no permitidos." >&2
        exit 1
        ;;
esac
if [ "$JANZU_DB_NAME" != "janzu" ]; then
    echo "[JANZU] El esquema del proyecto debe instalarse en la base janzu." >&2
    exit 1
fi

credentials_file="$(mktemp)"
trap 'rm -f "$credentials_file"' EXIT HUP INT TERM
chmod 600 "$credentials_file"
printf '[client]\nhost=%s\nport=%s\nuser=%s\npassword=%s\n' \
    "$JANZU_DB_HOST" "$JANZU_DB_PORT" "$JANZU_DB_USER" "$JANZU_DB_PASS" > "$credentials_file"

attempt=1
while [ "$attempt" -le 60 ]; do
    if mariadb --defaults-extra-file="$credentials_file" --connect-timeout=3 -e 'SELECT 1' >/dev/null 2>&1; then
        break
    fi
    sleep 2
    attempt=$((attempt + 1))
done

if [ "$attempt" -gt 60 ]; then
    echo "[JANZU] MySQL no estuvo disponible después de 120 segundos; Apache continúa activo." >&2
    exit 1
fi

# La imagen oficial de MySQL crea su base inicial con otro nombre. Primero
# conectamos al servidor sin seleccionar una base y creamos janzu si falta.
mariadb --defaults-extra-file="$credentials_file" \
    -e "CREATE DATABASE IF NOT EXISTS \`$JANZU_DB_NAME\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"

# CREATE TABLE IF NOT EXISTS e INSERT IGNORE conservan datos y hacen segura
# la repetición al reiniciar el servicio.
mariadb --defaults-extra-file="$credentials_file" "$JANZU_DB_NAME" < /var/www/html/database/janzu.sql
php /var/www/html/scripts/railway-bootstrap-admin.php
echo "[JANZU] Esquema y cuenta inicial verificados."
