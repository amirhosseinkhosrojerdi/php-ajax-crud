FROM php:8.3-apache
RUN docker-php-ext-install pdo_mysql \
 && mkdir -p /var/www/html/upload && chown www-data:www-data /var/www/html/upload
# Uploaded files are never executed as PHP
RUN printf '<Directory /var/www/html/upload>\n  php_admin_flag engine off\n  Options -Indexes\n</Directory>\n' \
      > /etc/apache2/conf-enabled/upload.conf
COPY src/ /var/www/html/
