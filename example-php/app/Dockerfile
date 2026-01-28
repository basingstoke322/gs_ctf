FROM php:8.2-apache as builder

CMD ["apache2-foreground"]

FROM builder as dev-envs

RUN apt-get update && apt-get install -y iputils-ping

COPY . /var/www/html

CMD ["apache2-foreground"]