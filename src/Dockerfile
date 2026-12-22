FROM php:8.3

# Instala dependencias necesarias para Composer (unzip/git) y copia Composer
RUN apt-get update && apt-get install -y unzip git && rm -rf /var/lib/apt/lists/*
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /app

COPY . /app

# Genera la carpeta vendor/ dentro del contenedor
RUN composer install --no-dev --optimize-autoloader

CMD php -S 0.0.0.0:$PORT -t /app/public /app/router.php