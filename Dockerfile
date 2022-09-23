FROM composer:latest as composer

FROM php:8.0 as base

WORKDIR /var/www

RUN apt update && apt install -y \
	build-essential \
	git \
    zip

COPY --from=composer /usr/bin/composer /usr/bin/composer

ENTRYPOINT ["./entrypoint.sh"]

CMD ["start"]

FROM base as development

RUN apt update  && \
    pecl install xdebug && \
	touch /var/log/xdebug.log

CMD ["start"]
