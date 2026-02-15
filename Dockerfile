FROM php:8.5-cli-alpine AS sio_test
RUN apk add --no-cache \
    git \
    zip \
    bash \
    postgresql-dev

# Setup php extensions
RUN docker-php-ext-install pdo_pgsql bcmath

ENV COMPOSER_CACHE_DIR=/tmp/composer-cache
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Setup php app user
ARG USER_ID=1000
RUN adduser -u ${USER_ID} -D -H app
USER app

COPY --chown=app . /app
WORKDIR /app

EXPOSE 8337

CMD ["php", "-S", "0.0.0.0:8337", "-t", "public"]
