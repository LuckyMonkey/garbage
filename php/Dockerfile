FROM php:8.3-fpm-bookworm

RUN apt-get update \
  && apt-get install -y --no-install-recommends libpq-dev nano fonts-inter fonts-font-awesome ca-certificates \
  && docker-php-ext-install pdo pdo_pgsql \
  && mkdir -p /root/.nano \
  && printf 'include /usr/share/nano/*.nanorc\nset linenumbers\nset softwrap\nset nowrap\n' > /root/.nanorc \
  && rm -rf /var/lib/apt/lists/*

WORKDIR /srv/php-public

COPY public/ /srv/php-public/
COPY src/ /srv/php-public/src/
COPY README.md /srv/README.md
