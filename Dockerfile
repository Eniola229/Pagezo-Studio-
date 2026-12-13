# Pagezo production image: nginx + PHP-FPM + queue worker + scheduler under supervisor, with FFmpeg for later phases.
FROM node:22-alpine AS assets
WORKDIR /app
COPY package.json ./
COPY scripts ./scripts
RUN mkdir -p public/assets && npm install --no-audit --no-fund

FROM php:8.3-fpm-alpine
RUN apk add --no-cache nginx supervisor ffmpeg icu-libs libzip libpng libjpeg-turbo libwebp freetype oniguruma curl bash \
 && apk add --no-cache --virtual .build icu-dev libzip-dev libpng-dev libjpeg-turbo-dev libwebp-dev freetype-dev oniguruma-dev $PHPIZE_DEPS \
 && docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp \
 && docker-php-ext-install pdo_mysql intl zip gd bcmath mbstring opcache pcntl \
 && apk del .build
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /var/www/html
COPY composer.json composer.lock* ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction
COPY . .
COPY --from=assets /app/public/assets/fonts ./public/assets/fonts
RUN composer dump-autoload --optimize --no-dev \
 && cp docker/nginx.conf /etc/nginx/nginx.conf \
 && cp docker/supervisord.conf /etc/supervisord.conf \
 && cp docker/php.ini /usr/local/etc/php/conf.d/zz-pagezo.ini \
 && chmod +x docker/entrypoint.sh \
 && chown -R www-data:www-data storage bootstrap/cache
EXPOSE 8080
ENTRYPOINT ["docker/entrypoint.sh"]
CMD ["supervisord", "-c", "/etc/supervisord.conf"]
