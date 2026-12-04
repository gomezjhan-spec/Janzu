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

# Enforces the same PHP-compatible MPM inside the running container as during
# image build. This also clears modules unexpectedly enabled by the platform.
rm -f /etc/apache2/mods-enabled/mpm_event.load /etc/apache2/mods-enabled/mpm_event.conf \
    /etc/apache2/mods-enabled/mpm_worker.load /etc/apache2/mods-enabled/mpm_worker.conf
a2enmod mpm_prefork rewrite headers >/dev/null
mpm_count="$(find /etc/apache2/mods-enabled -maxdepth 1 -name 'mpm_*.load' | wc -l)"
if [ "$mpm_count" -ne 1 ]; then
    echo "[JANZU] Apache debe tener un único MPM activo; encontró $mpm_count." >&2
    find /etc/apache2/mods-enabled -maxdepth 1 -name 'mpm_*.load' -print >&2
    exit 1
fi
printf '[JANZU] MPM activo: '
find /etc/apache2/mods-enabled -maxdepth 1 -name 'mpm_*.load' -printf '%f\n'
apache2ctl configtest

# Apache debe estar disponible de inmediato para que Railway complete su
# healthcheck. La inicialización es idempotente y corre aparte del servidor.
/usr/local/bin/janzu-db-init </dev/null &

exec apache2-foreground
