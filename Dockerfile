FROM php:8.3-apache

RUN apt-get update \
    && apt-get install -y --no-install-recommends ca-certificates \
    && rm -rf /var/lib/apt/lists/* \
    && docker-php-ext-install mysqli \
    && docker-php-ext-enable mysqli \
    && a2enmod rewrite

RUN { \
    echo "upload_max_filesize = 25M"; \
    echo "post_max_size = 30M"; \
    echo "output_buffering = 4096"; \
    echo "display_errors = Off"; \
    echo "log_errors = On"; \
    echo "session.cookie_httponly = 1"; \
    echo "session.use_strict_mode = 1"; \
} > /usr/local/etc/php/conf.d/tlalli-viva.ini

RUN { \
    echo "ServerName localhost"; \
} >> /etc/apache2/apache2.conf

RUN { \
    echo "<Directory /var/www/html>"; \
    echo "    AllowOverride All"; \
    echo "    Require all granted"; \
    echo "</Directory>"; \
    echo "<Directory /var/www/html/database>"; \
    echo "    Require all denied"; \
    echo "</Directory>"; \
    echo '<DirectoryMatch "^\.|/\.">'; \
    echo "    Require all denied"; \
    echo "</DirectoryMatch>"; \
} > /etc/apache2/conf-available/tlalli-security.conf \
    && a2enconf tlalli-security

WORKDIR /var/www/html
COPY . /var/www/html

RUN chown -R www-data:www-data /var/www/html/audios /var/www/html/imagenes \
    && chmod -R 775 /var/www/html/audios /var/www/html/imagenes

COPY docker-entrypoint.sh /usr/local/bin/docker-entrypoint.sh
RUN chmod +x /usr/local/bin/docker-entrypoint.sh

EXPOSE 10000

ENTRYPOINT ["/usr/local/bin/docker-entrypoint.sh"]
