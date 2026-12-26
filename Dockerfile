FROM node:20 AS frontend
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci
COPY . .
RUN npm run build

FROM php:8.4-apache
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

RUN apt-get update && apt-get install -y git curl libpng-dev libonig-dev libxml2-dev libzip-dev zip unzip sqlite3 libsqlite3-dev \
    && docker-php-ext-install pdo pdo_mysql pdo_sqlite mbstring exif pcntl bcmath gd zip \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

WORKDIR /var/www/html
COPY . .
COPY --from=frontend /app/public/build ./public/build

RUN composer install --no-dev --optimize-autoloader --no-interaction

RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

RUN sed -i 's|/var/www/html|/var/www/html/public|g' /etc/apache2/sites-available/000-default.conf

EXPOSE 80
CMD ["sh", "-c", "touch database/database.sqlite; touch storage/logs/laravel.log; chown -R www-data:www-data storage bootstrap/cache database; chmod -R 775 storage bootstrap/cache; php artisan migrate --force; php artisan tinker --execute=\"App\\Models\\User::updateOrCreate(['email'=>'admin@lab.com'], ['name'=>'Admin Lab','password'=>Hash::make('admin123'),'role'=>'admin']);\"; php artisan tinker --execute=\"DB::table('lokasis')->updateOrInsert(['nama'=>'Lab 1'], ['gedung'=>'Gedung Utama','lantai'=>'1','keterangan'=>'Lab 1','created_at'=>now(),'updated_at'=>now()]);\"; chown -R www-data:www-data storage bootstrap/cache database; apache2-foreground"]
