ARG PHP_VERSION=8.2
ARG DEPENDENCY_PROXY_PREFIX=${CI_DEPENDENCY_PROXY_DIRECT_GROUP_IMAGE_PREFIX:-gitlab.com/xint0-open-source/dependency_proxy/containers}
FROM ${DEPENDENCY_PROXY_PREFIX}/ghcr.io/phpstan/phpstan:latest-php${PHP_VERSION}
RUN composer global require phpstan/phpstan-phpunit