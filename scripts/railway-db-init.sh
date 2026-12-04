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

# La clave sólo se entrega al proceso cliente; no se escribe en archivos ni
# aparece en los argumentos del proceso.
db_client() {
    MYSQL_PWD="$JANZU_DB_PASS" mariadb --protocol=TCP --default-character-set=utf8mb4 --connect-timeout=3 \
        --host="$JANZU_DB_HOST" --port="$JANZU_DB_PORT" --user="$JANZU_DB_USER" "$@"
}

attempt=1
last_error=''
while [ "$attempt" -le 30 ]; do
    if last_error="$(db_client --database="$JANZU_DB_NAME" -Nse 'SELECT 1' 2>&1)"; then
        break
    fi
    sleep 2
    attempt=$((attempt + 1))
done

if [ "$attempt" -gt 30 ]; then
    echo "[JANZU] No se pudo acceder a la base asignada después de 60 segundos." >&2
    printf '[JANZU] Respuesta de MySQL: %s\n' "$last_error" >&2
    exit 1
fi

# La cuenta de aplicación sólo necesita acceso a la base asignada por Railway.
# Se omiten las sentencias locales CREATE DATABASE/USE; CREATE TABLE IF NOT
# EXISTS e INSERT IGNORE mantienen segura la repetición sin borrar información.
schema_file="$(mktemp)"
trap 'rm -f "$schema_file"' EXIT HUP INT TERM
sed -e '/^CREATE DATABASE IF NOT EXISTS janzu /d' \
    -e '/^USE janzu;$/d' /var/www/html/database/janzu.sql > "$schema_file"
db_client "$JANZU_DB_NAME" < "$schema_file"

# El primer despliegue importó el SQL sin fijar el juego de caracteres del
# cliente. Repara sólo textos de catálogo con mojibake; no toca inventario.
db_client "$JANZU_DB_NAME" <<'SQL'
SET NAMES utf8mb4;
UPDATE categorias
SET nombre = CONVERT(BINARY CONVERT(nombre USING latin1) USING utf8mb4),
    descripcion = CONVERT(BINARY CONVERT(descripcion USING latin1) USING utf8mb4)
WHERE nombre LIKE '%Ã%' OR nombre LIKE '%Â%'
   OR descripcion LIKE '%Ã%' OR descripcion LIKE '%Â%';
UPDATE productos
SET nombre = CONVERT(BINARY CONVERT(nombre USING latin1) USING utf8mb4),
    descripcion = CONVERT(BINARY CONVERT(descripcion USING latin1) USING utf8mb4)
WHERE nombre LIKE '%Ã%' OR nombre LIKE '%Â%'
   OR descripcion LIKE '%Ã%' OR descripcion LIKE '%Â%';
SQL

php /var/www/html/scripts/railway-bootstrap-admin.php
echo "[JANZU] Esquema y cuenta inicial verificados."

