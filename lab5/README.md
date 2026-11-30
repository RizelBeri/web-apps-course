# Лабораторна робота 5. Адміністративний інтерфейс на Blade і React

Вебпрограмування, ЗНУ. Студент: Євстігнєєв Р.Д., група 6.1224.
Предметний варіант: 5, «Продаж книжок» (тема оформлення `service-list`).

Застосунок є продовженням лабораторної роботи 4 (каталог на Laravel з HTML-сторінками, JSON API та OpenAPI-документацією). Додано адміністративну панель: оболонка сторінок і меню на Blade, дані на сторінках завантажує й показує React через наявний API.

## Стек

- Laravel 13, PHP 8.3 (образ `webdevops/php-nginx:8.3-alpine`)
- MySQL 8.4 (окремий сервіс Docker Compose, дані в іменованому volume)
- Vite 8, React 19.3.1, `@vitejs/plugin-react`, Tailwind CSS 4 (плагін Vite)
- Node.js 24 (на основній системі, для збірки фронтенду)

## Запуск

Усі команди Docker та npm виконуються в каталозі `lab5` в основній системі, команди Composer та Artisan, у контейнері.

1. Створіть `.env` на основі прикладу:

   ```bash
   cp .env.example .env
   ```

   У `.env` мають бути узгоджені значення (за потреби змініть порт і `APP_URL` разом):

   ```
   COMPOSE_PROJECT_NAME=lab5
   APP_ENV=local
   APP_URL=http://localhost:8082
   APP_PORT=8082
   ```

   Рядок `APP_KEY=` в `.env.example` порожній навмисно, ключ створюється на кроці 3.

2. Запустіть контейнери та дочекайтеся повідомлення `ready for connections` у журналі MySQL:

   ```bash
   docker compose config --quiet
   docker compose up -d
   docker compose logs mysql
   ```

3. Відкрийте термінал контейнера й підготуйте застосунок:

   ```bash
   docker compose exec --user application app sh
   ```

   Усередині контейнера, в `/app`:

   ```bash
   composer install
   php artisan key:generate
   php artisan config:clear
   php artisan migrate --seed
   ```

   Після наповнення в базі має бути 4 категорії та 12 продуктів (`php artisan db:show --counts`). Повторний `php artisan db:seed` не додає дублікатів і не перезаписує продукти.

4. Зберіть фронтенд в основній системі (каталог `lab5`):

   ```bash
   npm install
   npm run build
   ```

   Dev-сервер Vite не використовується, тому після кожної зміни в `resources/js` або `resources/css` потрібно повторити `npm run build`.

## Адреси

Порт `8082` наведено для стенда за замовчуванням.

| Адреса | Призначення |
|---|---|
| http://localhost:8082/admin | Адмінка: огляд (кількість позицій і категорій) |
| http://localhost:8082/admin/products | Адмінка: таблиця позицій із пагінацією |
| http://localhost:8082/admin/categories | Адмінка: таблиця категорій |
| http://localhost:8082/ | Головна сторінка публічного каталогу |
| http://localhost:8082/catalog | Публічний каталог із пошуком і фільтрами |
| http://localhost:8082/api/products | JSON API: список позицій (`data`, `links`, `meta`) |
| http://localhost:8082/api/categories | JSON API: список категорій (`data`) |
| http://localhost:8082/docs/api | Документація OpenAPI (Scramble) |

## Як працює адмінка

1. Маршрути `/admin`, `/admin/products` і `/admin/categories` оголошені через `Route::view()` у `routes/web.php`. Кожен відкриває представлення `admin.index` і передає `screen`, `title`, `description`.
2. Шаблон `resources/views/admin/index.blade.php` містить спільне меню, заголовок і контейнер `#admin-content` з атрибутом `data-screen`.
3. Точка входу `resources/js/admin.jsx` за значенням `data-screen` вибирає компонент (`Dashboard`, `ProductsTable` або `CategoriesTable`) і монтує його в контейнер.
4. Компонент у `useEffect` викликає `requestJson()` з `AbortController`, зберігає результат у стані й показує завантаження, помилку, порожній список або дані. Запит скасовується функцією очищення ефекту, а стан оновлюється лише тоді, коли `signal.aborted` дорівнює `false`.

Основні файли:

| Файл | Призначення |
|---|---|
| `resources/views/admin/index.blade.php` | Оболонка адмінки (меню, заголовок, контейнер) |
| `resources/css/admin.css` | Стилі та кольорова схема адмінки |
| `resources/js/admin.jsx` | Вибір і монтування компонента сторінки |
| `resources/js/admin/api.js` | `requestJson(url, signal)` |
| `resources/js/admin/RequestMessage.jsx` | Повідомлення про завантаження, помилку, порожній список |
| `resources/js/admin/Dashboard.jsx` | Дві картки: «Усього позицій» (`meta.total`) і «Категорій» |
| `resources/js/admin/ProductsTable.jsx` | Таблиця позицій і пагінація |
| `resources/js/admin/CategoriesTable.jsx` | Таблиця категорій |
| `vite.config.js` | Плагіни `laravel`, `tailwindcss`, `react`, точки входу |

## Перевірки

- Показники на сторінці «Огляд» збігаються з відповідями API на вкладці Network.
- Таблиця позицій: 9 рядків на першій сторінці, 3 на другій; запит `/api/products?page=2`.
- Стан завантаження перевірено тимчасовою затримкою 2 с у `requestJson()`.
- Стан помилки перевірено запитом до неіснуючої адреси `/api/categories-test-error` (статус 404).
- Порожній список перевірено відповіддю `{"data":[]}`.
- Вузький екран (390 px): таблиця прокручується горизонтально в межах свого контейнера.

## Зупинка

```bash
docker compose stop
```

Volume MySQL зберігається. Команда `docker compose down -v` видаляє його разом із даними, після чого знадобиться повторити `php artisan migrate --seed`.

Після перезавантаження системи контейнери не стартують самі: запустіть Docker і виконайте `docker compose up -d` у каталозі `lab5`. Повторно встановлювати залежності та збирати фронтенд не потрібно.
