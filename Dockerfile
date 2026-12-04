FROM php:8.3-apache

RUN apt-get update \
    && apt-get install -y --no-install-recommends mariadb-client \
    && rm -rf /var/lib/apt/lists/* \
    && docker-php-ext-install pdo_mysql mbstring \
    && a2enmod rewrite headers

COPY . /var/www/html/
COPY deploy/apache-janzu.conf /etc/apache2/conf-available/janzu.conf
COPY deploy/php-production.ini /usr/local/etc/php/conf.d/zz-janzu-production.ini
COPY scripts/railway-entrypoint.sh /usr/local/bin/janzu-entrypoint

RUN a2enconf janzu \
    && chmod 0755 /usr/local/bin/janzu-entrypoint \
    && mkdir -p /data/janzu/uploads \
    && chown -R www-data:www-data /data/janzu

EXPOSE 80
CMD ["janzu-entrypoint"]
