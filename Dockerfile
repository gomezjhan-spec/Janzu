FROM php:8.3-apache

RUN apt-get update \
    && apt-get install -y --no-install-recommends mariadb-client libonig-dev \
    && rm -rf /var/lib/apt/lists/* \
    && docker-php-ext-install pdo_mysql mbstring

COPY . /var/www/html/
COPY deploy/apache-janzu.conf /etc/apache2/conf-available/janzu.conf
COPY deploy/php-production.ini /usr/local/etc/php/conf.d/zz-janzu-production.ini
COPY scripts/railway-entrypoint.sh /usr/local/bin/janzu-entrypoint
COPY scripts/railway-db-init.sh /usr/local/bin/janzu-db-init

RUN rm -f /etc/apache2/mods-enabled/mpm_event.load /etc/apache2/mods-enabled/mpm_event.conf \
        /etc/apache2/mods-enabled/mpm_worker.load /etc/apache2/mods-enabled/mpm_worker.conf \
    && a2enmod mpm_prefork rewrite headers \
    && test "$(find /etc/apache2/mods-enabled -maxdepth 1 -name 'mpm_*.load' | wc -l)" -eq 1 \
    && find /var/www/html -type f -name '*.php' -not -path '*/tests/*' -exec php -l {} \; \
    && a2enconf janzu \
    && apache2ctl configtest \
    && chmod 0755 /usr/local/bin/janzu-entrypoint /usr/local/bin/janzu-db-init \
    && mkdir -p /data/janzu/uploads \
    && chown -R www-data:www-data /data/janzu

EXPOSE 80
CMD ["janzu-entrypoint"]
