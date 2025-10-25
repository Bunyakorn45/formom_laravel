FROM php:8.2-cli

RUN apt-get update && apt-get install -y \
    libzip-dev zip unzip git curl libpng-dev libonig-dev libxml2-dev \
  && docker-php-ext-install zip pcntl pdo_mysql

# ติดตั้ง Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

WORKDIR /var/www

# คัดลอกไฟล์ทั้งหมดก่อน
COPY . /var/www

# ติดตั้ง dependencies ของ Laravel
RUN composer install --no-interaction --prefer-dist

# สิทธิ์
RUN chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache || true

EXPOSE 8000

CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]