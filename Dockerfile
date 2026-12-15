FROM composer:2.11.2 AS composer

WORKDIR /app

COPY composer.json ./
COPY composer.lock ./

RUN composer install --no-dev --no-progress --no-autoloader

COPY . .

RUN composer dump-autoload --optimize --no-dev


FROM php:8.4.28-apache

RUN docker-php-ext-install mysqli \
    && docker-php-ext-install pdo_mysql

ENV APACHE_DOCUMENT_ROOT=/var/www/html/public

RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

WORKDIR /var/www/html

COPY --from=composer /app ./

CMD ["/var/www/html/entrypoint.sh"]
