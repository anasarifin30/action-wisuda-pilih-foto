FROM php:8.4-apache

ENV PORT=7860

RUN apt-get update && apt-get install -y --no-install-recommends \
    git \
    unzip \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    libpq-dev \
    libxml2-dev \
    libzip-dev \
    ca-certificates \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" pdo_mysql pdo_pgsql gd dom xml zip bcmath opcache \
    && rm -rf /var/lib/apt/lists/*

RUN { \
        echo "upload_max_filesize=12M"; \
        echo "post_max_size=64M"; \
        echo "memory_limit=256M"; \
    } > /usr/local/etc/php/conf.d/uploads.ini

RUN a2enmod rewrite headers \
    && echo 'Listen ${PORT}' > /etc/apache2/ports.conf \
    && echo 'ServerName localhost' > /etc/apache2/conf-available/servername.conf \
    && a2enconf servername

COPY docker/apache-vhost.conf /etc/apache2/sites-available/000-default.conf

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . .

RUN composer install --no-dev --prefer-dist --no-interaction --optimize-autoloader

COPY docker/start.sh /usr/local/bin/start-container
RUN sed -i 's/\r$//' /usr/local/bin/start-container \
    && chmod +x /usr/local/bin/start-container \
    && ln -sfn /var/www/html/storage/app/public /var/www/html/public/storage \
    && mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache /var/run/apache2 /var/lock/apache2 /var/log/apache2 \
    && chmod -R 777 storage bootstrap/cache /var/run/apache2 /var/lock/apache2 /var/log/apache2

EXPOSE 7860
CMD ["/usr/local/bin/start-container"]
