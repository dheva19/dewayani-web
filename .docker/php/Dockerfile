FROM php:8.4-fpm

# Install dependencies sistem
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    libzip-dev \
    libjpeg-dev \
    libfreetype6-dev

# Bersihkan cache
RUN apt-get clean && rm -rf /var/lib/apt/lists/*

# Install PHP extensions (PDO MySQL wajib untuk Laravel)
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd zip

# Install Composer 2.9.5
COPY --from=composer:2.9.5 /usr/bin/composer /usr/bin/composer

# Install Node.js 24.x (LTS terbaru 2026)
RUN curl -fsSL https://deb.nodesource.com/setup_24.x | bash - \
    && apt-get install -y nodejs

WORKDIR /var/www

# Copy user existing (opsional untuk hindari masalah permission di linux, di windows wsl biasanya aman)
RUN useradd -u 1000 -ms /bin/bash dev
RUN mkdir -p /home/dev/.composer && chown -R dev:dev /home/dev /var/www

USER dev
