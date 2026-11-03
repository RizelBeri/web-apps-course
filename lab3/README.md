# Lab 3 — Робота з базою даних у Laravel

Варіант 5: продаж книжок, тема `service-list`.
Євстігнєєв Р.Д., група 6.1224.

## Запуск

​```bash
cd lab3
cp .env.example .env
docker compose up -d
docker compose exec --user application app sh
​```

У контейнері (`/app`):

​```bash
composer install
php artisan key:generate
php artisan migrate --seed
​```

Застосунок: http://localhost:8080 , API: http://localhost:8080/api/catalog

## Повторне наповнення

`php artisan db:seed` не додає дублікатів і не перезаписує продукти.

## Postman

1. Імпортуйте `postman/lab3.postman_collection.json`.
2. За потреби змініть змінну колекції `base_url` (типово `http://localhost:8080`).
3. Запустіть колекцію через Collection Runner у порядку запитів.

## Зупинка

`docker compose stop` (volume MySQL зберігається; `docker compose down -v` видаляє дані).
