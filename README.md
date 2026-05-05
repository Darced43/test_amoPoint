Требования
PHP >= 8.1
Composer
MySQL / SQLite
Терминал

Установка и запуск
1. Зависимости и базовая настройка

composer install
cp .env.example .env
php artisan key:generate

2. Инициализация базы данных

php artisan session:table
php artisan cache:table

3. Миграции

php artisan migrate:fresh

4. Запуск

php artisan serve