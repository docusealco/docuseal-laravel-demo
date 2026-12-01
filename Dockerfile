FROM node:24-alpine AS assets

WORKDIR /app

COPY package.json package-lock.json vite.config.js ./

RUN npm ci

COPY resources ./resources

RUN npm run build

FROM dunglas/frankenphp:1-php8.4-alpine

ENV APP_ENV=production
ENV APP_DEBUG=false
ENV LOG_CHANNEL=stderr

WORKDIR /app

RUN install-php-extensions pdo_pgsql && \
    printf 'upload_max_filesize=50M\npost_max_size=55M\n' > "$PHP_INI_DIR/conf.d/uploads.ini"

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY composer.json composer.lock ./

RUN composer install --no-dev --no-scripts --no-autoloader

COPY artisan ./
COPY app ./app
COPY bootstrap ./bootstrap
COPY config ./config
COPY database ./database
COPY lang ./lang
COPY public ./public
COPY resources ./resources
COPY routes ./routes
COPY storage ./storage
COPY LICENSE README.md ./
COPY --from=assets /app/public/build ./public/build

RUN composer dump-autoload --optimize --no-dev

EXPOSE 8000
HEALTHCHECK CMD curl -f http://localhost:8000/up || exit 1
CMD ["sh", "-c", "php artisan migrate --force && exec frankenphp php-server --listen :8000 --root public/"]
