# syntax=docker/dockerfile:1

# ---------------------------------------------------------------------------
# Stage 1: dependencias PHP (sin dev)
# ---------------------------------------------------------------------------
FROM composer:2.8 AS vendor

WORKDIR /app

COPY composer.json composer.lock ./

# Se instala sin scripts porque artisan aun no esta copiado.
RUN composer install \
        --no-dev \
        --no-scripts \
        --no-autoloader \
        --no-interaction \
        --prefer-dist

COPY . .

# El manifest de paquetes (package:discover) se genera en el entrypoint, donde ya
# estan disponibles todas las extensiones de PHP y las variables de entorno.
RUN composer dump-autoload --no-dev --optimize --no-scripts

# ---------------------------------------------------------------------------
# Stage 2: assets front-end (Vite + Tailwind)
# ---------------------------------------------------------------------------
FROM node:22-alpine AS assets

WORKDIR /app

COPY package.json package-lock.json ./
RUN npm ci

COPY vite.config.js tailwind.config.js postcss.config.js ./
COPY resources ./resources
COPY public ./public

# tailwind.config.js escanea las vistas de paginacion de Laravel. Sin ellas,
# Tailwind purga en silencio las clases de la paginacion y sale sin estilos.
COPY --from=vendor \
    /app/vendor/laravel/framework/src/Illuminate/Pagination/resources/views \
    ./vendor/laravel/framework/src/Illuminate/Pagination/resources/views

RUN npm run build

# ---------------------------------------------------------------------------
# Stage 3: runtime (nginx + php-fpm + supervisor)
# ---------------------------------------------------------------------------
FROM php:8.3-fpm-alpine AS runtime

# Defaults seguros; se sobreescriben con las variables de entorno de Coolify.
ENV APP_ENV=production \
    APP_DEBUG=false

RUN apk add --no-cache \
        nginx \
        supervisor \
        bash \
        tzdata \
        icu-libs \
        libzip \
        libpng \
        libjpeg-turbo \
        freetype \
        mysql-client \
    && apk add --no-cache --virtual .build-deps \
        $PHPIZE_DEPS \
        icu-dev \
        libzip-dev \
        libpng-dev \
        libjpeg-turbo-dev \
        freetype-dev \
        linux-headers \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" \
        pdo_mysql \
        bcmath \
        intl \
        zip \
        gd \
        exif \
        pcntl \
        opcache \
    && pecl install redis \
    && docker-php-ext-enable redis \
    && apk del .build-deps \
    && rm -rf /tmp/pear

WORKDIR /var/www/html

# Configuracion de PHP, nginx y supervisor
COPY docker/php/php.ini /usr/local/etc/php/conf.d/zz-app.ini
COPY docker/php/opcache.ini /usr/local/etc/php/conf.d/zz-opcache.ini
COPY docker/php/www.conf /usr/local/etc/php-fpm.d/zz-www.conf
COPY docker/nginx/nginx.conf /etc/nginx/nginx.conf
COPY docker/supervisor/supervisord.conf /etc/supervisor/supervisord.conf

# Codigo de la aplicacion + dependencias ya resueltas
COPY --from=vendor /app /var/www/html
COPY --from=assets /app/public/build /var/www/html/public/build

COPY docker/entrypoint.sh /usr/local/bin/entrypoint
COPY docker/run-queue-worker.sh /usr/local/bin/run-queue-worker
COPY docker/run-scheduler.sh /usr/local/bin/run-scheduler
RUN chmod +x /usr/local/bin/entrypoint \
             /usr/local/bin/run-queue-worker \
             /usr/local/bin/run-scheduler \
    && sed -i 's/\r$//' /usr/local/bin/entrypoint \
                        /usr/local/bin/run-queue-worker \
                        /usr/local/bin/run-scheduler

# Directorios que Laravel necesita escribir + limpieza de caches heredados
RUN mkdir -p \
        storage/app/public \
        storage/framework/cache/data \
        storage/framework/sessions \
        storage/framework/testing \
        storage/framework/views \
        storage/logs \
        bootstrap/cache \
        /var/lib/nginx/logs \
        /var/lib/nginx/tmp/client_body \
        /var/lib/nginx/tmp/fastcgi \
        /var/lib/nginx/tmp/proxy \
        /run/nginx \
    && rm -f bootstrap/cache/*.php \
    && chown -R www-data:www-data storage bootstrap/cache /var/lib/nginx /run/nginx \
    && chmod -R ug+rwX storage bootstrap/cache

EXPOSE 8080

HEALTHCHECK --interval=30s --timeout=5s --start-period=40s --retries=3 \
    CMD wget -qO- http://127.0.0.1:8080/up > /dev/null 2>&1 || exit 1

ENTRYPOINT ["entrypoint"]
CMD ["supervisord", "-c", "/etc/supervisor/supervisord.conf"]
