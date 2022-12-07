ARG PHP_VERSION=7.4
FROM composer as composer
FROM mlocati/php-extension-installer as php-extension-installer
FROM php:${PHP_VERSION}-cli-alpine
COPY --from=composer /usr/bin/composer /usr/local/bin/
COPY --from=php-extension-installer /usr/bin/install-php-extensions /usr/local/bin/
RUN install-php-extensions \
  xdebug \
  zip
VOLUME /usr/src/app
WORKDIR /usr/src/app