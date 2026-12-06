FROM php:8.5-fpm-alpine

ARG UID=1000
ARG GID=1000

# PHP extensions (installer helper handles build deps)
COPY --from=ghcr.io/mlocati/php-extension-installer:latest /usr/bin/install-php-extensions /usr/local/bin/
RUN install-php-extensions pdo_pgsql pgsql bcmath intl zip gd exif pcntl opcache redis

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

RUN apk add --no-cache git unzip bash curl

# Run as non-root user matching your host UID/GID so file permissions stay sane
RUN addgroup -g ${GID} app && adduser -D -u ${UID} -G app app

COPY local.ini /usr/local/etc/php/conf.d/zz-local.ini

WORKDIR /var/www/html
USER app