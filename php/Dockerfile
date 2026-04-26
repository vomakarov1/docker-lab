FROM php:8.4-fpm-alpine

ARG CONTAINER_UID
ARG CONTAINER_GID

ARG CONTAINER_USER
ARG CONTAINER_GROUP

RUN addgroup -g ${CONTAINER_GID} ${CONTAINER_GROUP} || true
RUN adduser -D -u ${CONTAINER_UID} -G ${CONTAINER_GROUP} ${CONTAINER_USER} || true

RUN docker-php-ext-install pdo_mysql

RUN apk add --no-cache $PHPIZE_DEPS \
    && pecl install redis \
    && docker-php-ext-enable redis \
    && apk del $PHPIZE_DEPS

COPY www.conf /usr/local/etc/php-fpm.d/www.conf

RUN mkdir -p /var/www/html && chown -R ${CONTAINER_USER}:${CONTAINER_GROUP} /var/www/html

RUN sed -i "s/\${CONTAINER_USER}/${CONTAINER_USER}/g; s/\${CONTAINER_GROUP}/${CONTAINER_GROUP}/g" /usr/local/etc/php-fpm.d/www.conf

USER ${CONTAINER_USER}

WORKDIR /var/www/html

EXPOSE 9000

CMD ["php-fpm"]
