FROM php:8.4-cli

RUN apt-get update && apt-get install -y \
    git unzip libzip-dev libonig-dev libxml2-dev zip curl \
    && docker-php-ext-install mbstring xml zip \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

COPY . .

RUN composer install --no-interaction

EXPOSE 8000

CMD sh -c "if [ ! -f .env ]; then cp .env.example .env; fi; php artisan key:generate --force || true; php artisan serve --host=0.0.0.0 --port=8000"
