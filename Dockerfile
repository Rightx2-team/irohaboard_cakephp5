FROM php:8.6.1-apache

COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

# Install system packages / システムパッケージのインストール
RUN apt-get update \
    && apt-get install -y libicu-dev libonig-dev libzip-dev libldap2-dev unzip \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# Install PHP extensions / PHP拡張をインストール
RUN docker-php-ext-install pdo pdo_mysql intl mbstring zip ldap

# Enable Apache mod_rewrite / Apache mod_rewrite を有効化
RUN a2enmod rewrite

# Copy PHP and Apache configuration / PHP・Apache設定をコピー
COPY docker/php/php.ini /usr/local/etc/php/conf.d/app.ini
COPY docker/apache/000-default.conf /etc/apache2/sites-available/000-default.conf

# Copy application source / アプリケーションをコピー
COPY . /var/www/html/

WORKDIR /var/www/html

RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader --no-scripts \
    && mkdir -p tmp/cache/models tmp/cache/persistent tmp/cache/views tmp/sessions tmp/tests \
        logs files webroot/files webroot/uploads

# Set file permissions / ファイルパーミッションを設定
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html \
    && chmod -R 777 /var/www/html/tmp \
    && chmod -R 777 /var/www/html/logs \
    && chmod -R 777 /var/www/html/files

# Set entrypoint script / エントリポイントスクリプトを設定
COPY docker/entrypoint.sh /entrypoint.sh
RUN chmod +x /entrypoint.sh

ENTRYPOINT ["/entrypoint.sh"]
CMD ["apache2-foreground"]
