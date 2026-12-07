ARG BASE_IMAGE=php:8.1-cli-alpine
FROM ${BASE_IMAGE}

RUN php -r "readfile('http://getcomposer.org/installer');" | php -- --install-dir=/usr/bin/ --filename=composer
RUN apk add --no-cache python3 git

# Some base images (e.g. PHP 8.6) do not bundle mbstring, which PHPUnit requires
RUN php -m | grep -q '^mbstring$' || ( \
    apk add --no-cache --virtual .build-deps $PHPIZE_DEPS oniguruma-dev \
    && docker-php-ext-install mbstring \
    && apk add --no-cache oniguruma \
    && apk del .build-deps )

RUN addgroup -g 1000 appuser && \
    adduser -D -u 1000 -G appuser -h /home/appuser appuser

USER 1000:1000
