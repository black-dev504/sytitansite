# Use the official PHP image with Apache
FROM php:8.2-apache

# 1. Install system dependencies and Node.js
# We need Node.js installed inside this PHP container to run 'npm run build'
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    git \
    curl \
    gnupg \
    && curl -fsSL https://deb.nodesource.com/setup_20.x | bash - \
    && apt-get install -y nodejs

# 2. Clear cache to keep image size down
RUN apt-get clean && rm -rf /var/lib/apt/lists/*

# 3. Install PHP extensions required by Laravel
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd

# 4. Get Composer (The PHP package manager)
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# 5. Set working directory
WORKDIR /var/www/html

# 6. Copy project files
COPY . .

# 7. Install PHP dependencies FIRST
# This creates the /vendor folder that your previous error was missing
RUN composer install --no-dev --optimize-autoloader

# 8. Install Node dependencies & Build Assets
# Now that /vendor exists, Vite can find the flux.css file
RUN npm install && npm run build

# 9. Set permissions for Laravel storage
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

# 10. Configure Apache DocumentRoot to point to /public (Standard Laravel setup)
ENV APACHE_DOCUMENT_ROOT /var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/000-default.conf
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf

# 11. Enable mod_rewrite for Laravel URL routing
RUN a2enmod rewrite

# 12. Expose Port 80
EXPOSE 80
