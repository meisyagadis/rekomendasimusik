FROM php:8.2-apache

# Install ekstensi PDO MySQL yang dibutuhkan aplikasi
RUN docker-php-ext-install pdo_mysql

# Aktifkan Apache mod_rewrite untuk routing .htaccess
RUN a2enmod rewrite

# Izinkan .htaccess di /var/www/html, nonaktifkan directory listing & versi server Apache
RUN printf "<Directory /var/www/html>\n\tAllowOverride All\n\tOptions -Indexes +FollowSymLinks\n\tRequire all granted\n</Directory>\nServerTokens Prod\nServerSignature Off\n" > /etc/apache2/conf-enabled/app.conf \
    && printf "expose_php = Off\ndisplay_errors = Off\nlog_errors = On\n" > /usr/local/etc/php/conf.d/security.ini

WORKDIR /var/www/html

COPY . /var/www/html/

# Pastikan Apache (www-data) bisa menulis cache TF-IDF, dataset CSV, dan config
RUN mkdir -p /var/www/html/database/dataset \
    && chown -R www-data:www-data /var/www/html/database/dataset /var/www/html/config

EXPOSE 80

# Railway menyuntikkan port dinamis via env $PORT
CMD ["sh", "-c", "PORT=${PORT:-80}; sed -i -E \"s/Listen [0-9]+/Listen ${PORT}/g\" /etc/apache2/ports.conf && sed -i -E \"s/:[0-9]+>/:${PORT}>/g\" /etc/apache2/sites-available/000-default.conf && exec apache2-foreground"]

