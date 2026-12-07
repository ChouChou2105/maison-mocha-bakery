FROM php:8.3-apache
RUN apt-get update && apt-get install -y git unzip libssl-dev libzip-dev \
 && pecl install mongodb && docker-php-ext-enable mongodb \
 && docker-php-ext-install zip && a2enmod rewrite
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
WORKDIR /var/www/html
COPY . .
RUN composer install --no-dev --optimize-autoloader \
 && chown -R www-data:www-data storage bootstrap/cache
CMD sed -i "s/Listen 80/Listen ${PORT:-10000}/" /etc/apache2/ports.conf \
 && sed -i "s/:80/:${PORT:-10000}/" /etc/apache2/sites-available/000-default.conf \
 && apache2-foreground