FROM php:8.2-apache

RUN docker-php-ext-install pdo_mysql \
 && { echo 'upload_max_filesize=4M'; echo 'post_max_size=6M'; } > /usr/local/etc/php/conf.d/uploads.ini \
 && sed -ri 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/000-default.conf

COPY . /var/www/html/
RUN mkdir -p /var/www/html/public/uploads && chown -R www-data:www-data /var/www/html/public/uploads
