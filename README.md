# Тестовое задание (Junior PHP Developer)

Простой REST API на Laravel для работы со списком задач.

## Как запустить

1. Установите зависимости:
   ```bash
   composer install
   npm install   # или pnpm install если используется pnpm
   ```
2. Скопируйте `.env.example` в `.env` и настройте подключение к базе данных:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
3. Выполните миграции и (опционально) сиды:
   ```bash
   php artisan migrate
   ```
4. Запустите встроенный сервер Laravel:
   ```bash
   php artisan serve
   ```
   Сервер будет доступен по адресу `http://localhost:8000`.

## Маршруты с префиксом `api`

| Метод | URI              | Описание                   |
|-------|------------------|----------------------------|
| GET   | `/api/tasks`     | Получить список задач      |
| POST  | `/api/tasks`     | Создать новую задачу       |
| GET   | `/api/tasks/{id}`| Получить задачу по ID      |
| PUT   | `/api/tasks/{id}`| Обновить задачу по ID      |
| PATCH | `/api/tasks/{id}`| Частично обновить задачу   |
| DELETE| `/api/tasks/{id}`| Удалить задачу по ID       |

> Все маршруты определены в `routes/api.php` и контролируются `TaskController`.

> **Примечание:** CSRF-проверка отключена для маршрутов `tasks` и `tasks/*` в `bootstrap/app.php`, чтобы можно было тестировать API без авторизации.
