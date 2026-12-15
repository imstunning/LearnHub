FROM php:8.5-apache

RUN apt-get update && apt-get install -y \
    libicu-dev libonig-dev unzip curl \
    && docker-php-ext-install intl mbstring mysqli \
    && a2enmod rewrite headers \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

WORKDIR /var/www/html

COPY . .

RUN COMPOSER_ALLOW_SUPERUSER=1 composer install \
    --no-dev --no-interaction --prefer-dist --optimize-autoloader \
    && bash tools/fetch-design-deps.sh

COPY deploy/apache.conf /etc/apache2/sites-available/000-default.conf

RUN sed -i 's/Listen 80$/Listen 8080/' /etc/apache2/ports.conf

RUN a2dismod mpm_event mpm_worker     && a2enmod mpm_prefork     && apache2ctl configtest

EXPOSE 8080

CMD ["bash", "deploy/start.sh"]
