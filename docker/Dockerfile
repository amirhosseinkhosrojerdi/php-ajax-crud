FROM php:8.6-apache

RUN apt-get update \
 && apt-get install -y --no-install-recommends libonig-dev \
 && docker-php-ext-install mbstring pdo_mysql \
 && rm -rf /var/lib/apt/lists/* \
 && printf 'expose_php = Off\ndisplay_errors = Off\nlog_errors = On\n' > "$PHP_INI_DIR/conf.d/app.ini"

# serve public/ only, src/ and database/ are not reachable from the browser
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf

COPY docker/uploads.conf /etc/apache2/conf-enabled/uploads.conf

COPY . /var/www/html
RUN mkdir -p public/uploads && chown www-data:www-data public/uploads
