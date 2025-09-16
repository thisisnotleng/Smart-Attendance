# Use official PHP Apache image
FROM php:8.1-apache

# Install system dependencies needed to build PHP extensions
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    git \
    curl \
    pkg-config \
    build-essential \
    && docker-php-ext-install pdo pdo_mysql \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Enable Apache mod_rewrite (useful for pretty URLs if needed)
RUN a2enmod rewrite

# Copy your PHP application into the container
COPY public/ /var/www/html/

# Expose port 80 for web traffic
EXPOSE 80

# Start Apache in foreground
CMD ["apache2-foreground"]
