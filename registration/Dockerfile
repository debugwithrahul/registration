FROM php:8.2-apache

# Enable mysqli for MySQL connections
RUN docker-php-ext-install mysqli && docker-php-ext-enable mysqli

# Copy project files into Apache web root
COPY . /var/www/html/

# Listen on Render's $PORT (defaults to 80 locally)
CMD ["sh", "-c", "sed -i \"s/Listen 80/Listen ${PORT:-80}/g\" /etc/apache2/ports.conf && sed -i \"s/:80/:${PORT:-80}/g\" /etc/apache2/sites-available/000-default.conf && apache2-foreground"]
