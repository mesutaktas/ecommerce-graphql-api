FROM php:8.4-fpm

# Sistem paketlerini kur
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    libpq-dev \
    netcat-traditional \
    wget \
    && rm -rf /var/lib/apt/lists/*

# PHP extensionlarını kur
RUN docker-php-ext-install pdo_pgsql pgsql mbstring exif pcntl bcmath gd

# Redis extension kur
RUN pecl install redis && docker-php-ext-enable redis

# Composer kur
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# PHP yapılandırması
RUN echo "memory_limit = 256M" >> /usr/local/etc/php/conf.d/docker-php-memlimit.ini \
    && echo "upload_max_filesize = 20M" >> /usr/local/etc/php/conf.d/docker-php-uploads.ini \
    && echo "post_max_size = 20M" >> /usr/local/etc/php/conf.d/docker-php-uploads.ini \
    && echo "max_execution_time = 60" >> /usr/local/etc/php/conf.d/docker-php-time.ini

# Çalışma dizini
WORKDIR /var/www/html

# Composer bağımlılıklarını kur
COPY composer.json composer.lock ./
RUN composer install --no-dev --optimize-autoloader --no-scripts

# Dosyaları kopyala
COPY . .

# Entrypoint scriptini kopyala
COPY docker/docker-entrypoint.sh /usr/local/bin/
RUN chmod +x /usr/local/bin/docker-entrypoint.sh

# Gerekli izinleri ayarla
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# Güvenlik için root olmayan kullanıcı
USER www-data

EXPOSE 9000

ENTRYPOINT ["/usr/local/bin/docker-entrypoint.sh"]