FROM php:8.4-apache

WORKDIR /var/www/html

ARG IMAGICK_VERSION=3.8.1

ENV COMPOSER_ALLOW_SUPERUSER=1

RUN apt-get update && apt-get install -y --no-install-recommends \
    git \
    cron \
    msmtp \
    libmagickwand-dev \
    libzip-dev \
    zip \
    unzip \
    && docker-php-ext-install pdo_mysql sockets bcmath zip \
    && curl -fsSL "https://github.com/Imagick/imagick/archive/refs/tags/${IMAGICK_VERSION}.tar.gz" -o /tmp/imagick.tar.gz \
    && pecl install /tmp/imagick.tar.gz \
    && docker-php-ext-enable imagick \
    && curl -fsSL https://getcomposer.org/installer -o /tmp/composer-setup.php \
    && php /tmp/composer-setup.php \
    --filename=composer \
    --install-dir=/usr/local/bin \
    && curl -fsSL https://deb.nodesource.com/setup_24.x -o /tmp/nodesource-setup.sh \
    && bash /tmp/nodesource-setup.sh \
    && apt-get install -y nodejs \
    && apt-get clean && rm -rf /var/lib/apt/lists/* /tmp/*

COPY etc/crontab /etc/crontab
COPY etc/msmtprc /etc/msmtprc
COPY etc/apache2/conf-available/disable-env.conf /etc/apache2/conf-available/disable-env.conf
COPY etc/apache2/conf-available/disable-logs.conf /etc/apache2/conf-available/disable-logs.conf
COPY shdotenv /usr/local/bin/shdotenv
COPY entrypoint.sh /entrypoint.sh

RUN chmod 644 /etc/crontab \
    && touch /var/log/cron.log \
    && chown www-data:www-data /var/log/cron.log \
    && chmod 664 /var/log/cron.log \
    && chown www-data:www-data /etc/msmtprc \
    && chmod 600 /etc/msmtprc \
    && touch /var/log/msmtp.log \
    && chown www-data:www-data /var/log/msmtp.log \
    && chmod 600 /var/log/msmtp.log \
    && echo 'sendmail_path = "/usr/bin/msmtp -t"' > /usr/local/etc/php/conf.d/sendmail.ini \
    && a2enconf disable-env \
    && a2enconf disable-logs \
    && chmod +x /usr/local/bin/shdotenv \
    && chmod +x /entrypoint.sh \
    && a2enmod rewrite

ENTRYPOINT ["/entrypoint.sh"]
CMD ["apache2-foreground"]
