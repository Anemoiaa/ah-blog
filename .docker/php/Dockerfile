FROM php:8.3-fpm-alpine

ARG APP_UID=1000
ARG APP_GID=1000

RUN docker-php-ext-install pdo_mysql

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# пользователь с uid/gid хоста, чтобы vendor/ и var/ не создавались от root
RUN (getent group "$APP_GID" || addgroup -g "$APP_GID" app) \
    && adduser -D -u "$APP_UID" -G "$(getent group "$APP_GID" | cut -d: -f1)" app

USER app

WORKDIR /var/www/html
