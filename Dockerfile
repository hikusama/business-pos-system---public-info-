# Use stable PHP 8.2 with Apache
FROM php:8.2.17-apache-bookworm

# Install required system packages
RUN apt-get update && apt-get install -y --no-install-recommends \
    ssmtp \
    mailutils \
    curl \
    git \
    && rm -rf /var/lib/apt/lists/*

# Install PHP extensions
RUN docker-php-ext-install pdo pdo_mysql mysqli opcache

# Enable Apache modules
RUN a2enmod rewrite \
    && a2enmod headers \
    && a2enmod ssl

# Copy Apache configuration for proper rewrite rules
COPY docker/apache.conf /etc/apache2/sites-available/000-default.conf
COPY docker/php.ini /usr/local/etc/php/conf.d/custom.ini

# Set proper permissions
RUN chown -R www-data:www-data /var/www/html

# Set timezone
ENV TZ=UTC

# Expose ports
EXPOSE 80 443

# Start Apache
CMD ["apache2-foreground"]
