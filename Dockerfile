# syntax=docker/dockerfile:1
#
# Imagen base de Pasquino 3.0 (PHP 8 + Apache) pensada para k8s.
# El framework queda en /var/pasquino y en el include_path de PHP, así las apps
# (econtrol, horarios, etc.) hacen FROM esta imagen y copian su código en /var/www/app.
#
#   docker build -t asivas/pasquino:3.0 .
#   docker build --build-arg PHP_VERSION=8.4 -t asivas/pasquino:3.0-php8.4 .

ARG PHP_VERSION=8.3

FROM composer:2 AS composer

FROM php:${PHP_VERSION}-apache-bookworm

LABEL maintainer="Lucas Vidaguren <lucas.vidaguren@asivas.com.ar>" \
      org.opencontainers.image.title="pasquino" \
      org.opencontainers.image.version="3.0" \
      org.opencontainers.image.source="https://github.com/asivas/pasquino"

ENV TZ=America/Argentina/Buenos_Aires \
    LANG=es_AR.UTF-8 \
    LC_ALL=es_AR.UTF-8 \
    PASQUINO_DIR=/var/pasquino \
    APP_DIR=/var/www/app \
    APACHE_DOCUMENT_ROOT=/var/www/app/public \
    APACHE_PORT=80 \
    PHP_MEMORY_LIMIT=256M \
    PHP_UPLOAD_MAX_FILESIZE=20M \
    PHP_POST_MAX_SIZE=20M \
    PHP_MAX_EXECUTION_TIME=60 \
    PHP_DISPLAY_ERRORS=Off \
    PHP_ERROR_REPORTING=22519

# Paquetes del sistema y extensiones de PHP.
# (mcrypt y xmlrpc no existen en PHP 8; mysql_* tampoco, se usa mysqli/pdo_mysql)
RUN set -eux; \
    apt-get update; \
    DEBIAN_FRONTEND=noninteractive apt-get upgrade -y; \
    DEBIAN_FRONTEND=noninteractive apt-get install -y --no-install-recommends \
        cups-client git unzip locales tzdata \
        libfreetype6-dev libjpeg62-turbo-dev libpng-dev libwebp-dev \
        libicu-dev libzip-dev libtidy-dev libxml2-dev; \
    sed -i -e 's/^# *\(es_AR.UTF-8\)/\1/' -e 's/^# *\(en_US.UTF-8\)/\1/' /etc/locale.gen; \
    locale-gen; \
    ln -fs /usr/share/zoneinfo/${TZ} /etc/localtime; echo ${TZ} > /etc/timezone; \
    docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp; \
    docker-php-ext-install -j"$(nproc)" \
        mysqli pdo_mysql gd intl zip tidy gettext bcmath soap opcache; \
    apt-get purge -y --auto-remove \
        libfreetype6-dev libjpeg62-turbo-dev libpng-dev libwebp-dev \
        libicu-dev libzip-dev libtidy-dev libxml2-dev; \
    DEBIAN_FRONTEND=noninteractive apt-get install -y --no-install-recommends \
        libfreetype6 libjpeg62-turbo libpng16-16 libwebp7 libicu72 libzip4 libtidy5deb1 libxml2; \
    rm -rf /var/lib/apt/lists/*

# Dependencias PEAR que usa el framework (Auth, MDB2, HTML_QuickForm, Log, Mail...).
# Van a /usr/local/lib/php, que ya está en el include_path.
RUN set -eux; \
    pear config-set preferred_state beta; \
    pear channel-update pear.php.net; \
    pear install -o \
        Archive_Tar Console_Getopt Structures_Graph XML_Util XML_Parser \
        HTML_Common HTML_QuickForm \
        Auth Auth_SASL \
        DB File Log \
        MDB2 MDB2_Driver_mysqli \
        Mail Mail_Mime Mail_mimeDecode Net_SMTP Net_Socket Net_URL; \
    pear clear-cache; \
    rm -rf /tmp/pear ~/.pearrc

# Auth 1.6.4, HTML_QuickForm 3.2.16, Net_URL y otros PEAR no tienen versión para PHP 8:
# se adaptan en el lugar (`=& new`, constructores PHP 4, `$str{0}`). Ver docker/php/patch-pear-php8.php
COPY docker/php/patch-pear-php8.php /usr/local/bin/patch-pear-php8.php
RUN set -eux; \
    php /usr/local/bin/patch-pear-php8.php /usr/local/lib/php Auth.php Auth HTML Net XML MDB2.php MDB2 DB.php DB Log.php Log Mail.php Mail File.php File; \
    for f in $(find /usr/local/lib/php/Auth* /usr/local/lib/php/HTML /usr/local/lib/php/Net /usr/local/lib/php/MDB2* /usr/local/lib/php/Mail* /usr/local/lib/php/Log* /usr/local/lib/php/File* -name '*.php' -not -path '*/tests/*' -not -path '*/docs/*'); do \
        php -l "$f" >/dev/null; \
    done

COPY --from=composer /usr/bin/composer /usr/bin/composer

# PHP: configuración de producción + la de pasquino (include_path, límites por ENV, hardening)
RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"
COPY docker/php/00-pasquino.ini docker/php/99-hardening.ini $PHP_INI_DIR/conf.d/

# El framework
COPY . ${PASQUINO_DIR}

# Apache: vhost apuntando a la app, aliases de recursos de pasquino (js/css), puerto APACHE_PORT
COPY docker/apache/000-default.conf /etc/apache2/sites-available/000-default.conf
COPY docker/apache/ports.conf /etc/apache2/ports.conf
RUN set -eux; \
    sed -e "s#{pasquino}#${PASQUINO_DIR}#g" ${PASQUINO_DIR}/.alias_apache.conf \
        > /etc/apache2/conf-available/pasquino.conf; \
    a2enconf pasquino; \
    echo 'ServerName localhost' > /etc/apache2/conf-available/servername.conf; a2enconf servername; \
    a2enmod rewrite headers proxy proxy_http; \
    sed -i -e 's/^ServerTokens .*/ServerTokens Prod/' -e 's/^ServerSignature .*/ServerSignature Off/' \
        /etc/apache2/conf-available/security.conf; \
    mkdir -p ${APP_DIR}/public; \
    chown -R www-data:www-data ${APP_DIR} /var/run/apache2 /var/lock/apache2 /var/log/apache2

# La app puede ser un checkout montado, de otro usuario: sin esto git se niega a leerlo ("dubious ownership")
# y las apps que muestran su versión con `git describe` no la encuentran
RUN git config --system --add safe.directory ${APP_DIR}

WORKDIR ${APP_DIR}

# Corre sin root (compatible con runAsNonRoot en k8s)
USER www-data
EXPOSE 80

CMD ["apache2-foreground"]
