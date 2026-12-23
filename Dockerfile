FROM dunglas/frankenphp:1-php8.3

RUN install-php-extensions pdo_pgsql

WORKDIR /app

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY composer.json composer.lock* ./
RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader

COPY . .

ENV SERVER_NAME=:80
EXPOSE 80

CMD ["frankenphp", "php-server", "--listen", ":80", "--root", "/app/public"]
