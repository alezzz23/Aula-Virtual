# Dockerfile optimizado para Aula Virtual
# Basado en PHP 8.0 con Apache para compatibilidad con la aplicación

FROM php:8.0-apache

# Información del mantenedor
LABEL maintainer="Aula Virtual Team"
LABEL description="Contenedor optimizado para Aula Virtual - Sistema de gestión educativa"

# Instalar dependencias del sistema
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libzip-dev \
    libicu-dev \
    libonig-dev \
    libxml2-dev \
    unzip \
    curl \
    git \
    && rm -rf /var/lib/apt/lists/*

# Configurar extensiones GD
RUN docker-php-ext-configure gd --with-freetype --with-jpeg

# Instalar extensiones PHP necesarias
RUN docker-php-ext-install \
    pdo \
    pdo_mysql \
    mysqli \
    gd \
    zip \
    intl \
    mbstring \
    xml \
    opcache

# Habilitar mod_rewrite de Apache
RUN a2enmod rewrite

# Configurar PHP para producción
RUN { \
    echo 'opcache.memory_consumption=128'; \
    echo 'opcache.interned_strings_buffer=8'; \
    echo 'opcache.max_accelerated_files=4000'; \
    echo 'opcache.revalidate_freq=2'; \
    echo 'opcache.fast_shutdown=1'; \
    echo 'opcache.enable_cli=1'; \
    echo 'upload_max_filesize=50M'; \
    echo 'post_max_size=50M'; \
    echo 'max_execution_time=300'; \
    echo 'memory_limit=256M'; \
    echo 'date.timezone=America/Lima'; \
} > /usr/local/etc/php/conf.d/custom.ini

# Configurar Apache
RUN { \
    echo '<VirtualHost *:80>'; \
    echo '    DocumentRoot /var/www/html'; \
    echo '    <Directory /var/www/html>'; \
    echo '        AllowOverride All'; \
    echo '        Require all granted'; \
    echo '    </Directory>'; \
    echo '    ErrorLog ${APACHE_LOG_DIR}/error.log'; \
    echo '    CustomLog ${APACHE_LOG_DIR}/access.log combined'; \
    echo '</VirtualHost>'; \
} > /etc/apache2/sites-available/000-default.conf

# Crear directorio de trabajo
WORKDIR /var/www/html

# Copiar archivos de la aplicación
COPY . /var/www/html/

# Crear directorios necesarios para uploads
RUN mkdir -p /var/www/html/dashboard/files/eventos \
    && mkdir -p /var/www/html/dashboard/files/planes \
    && mkdir -p /var/www/html/dashboard/files/tarea \
    && mkdir -p /var/www/html/dashboard/action/imagenes

# Establecer permisos correctos
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html \
    && chmod -R 777 /var/www/html/dashboard/files \
    && chmod -R 777 /var/www/html/dashboard/action/imagenes

# Crear usuario no privilegiado para mayor seguridad
RUN groupadd -r aulavirtual && useradd -r -g aulavirtual aulavirtual

# Exponer puerto 80
EXPOSE 80

# Healthcheck para verificar el estado del contenedor
HEALTHCHECK --interval=30s --timeout=10s --start-period=5s --retries=3 \
    CMD curl -f http://localhost/ || exit 1

# Comando por defecto
CMD ["apache2-foreground"]