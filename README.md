# AmoPoint - тестовое задание

Laravel 11 + PostgreSQL + Docker. Реализованы обязательные части и бонусный счётчик посещений.

## Запуск

```bash
cp .env.example .env
cp backend/.env.example backend/.env
docker compose up -d --build
docker compose exec --user "$(id -u):$(id -g)" app php artisan key:generate
docker compose exec --user "$(id -u):$(id -g)" app php artisan migrate --force
docker compose exec --user "$(id -u):$(id -g)" app php artisan db:seed --force
docker compose exec --user "$(id -u):$(id -g)" app npm ci
docker compose exec --user "$(id -u):$(id -g)" app npm run build
```

Приложение: `http://localhost:8080`

## Часть 1 - Laravel

Команда получает текущую погоду из Open-Meteo и сохраняет её в таблицу `weather_reports`.

```bash
docker compose exec --user "$(id -u):$(id -g)" app php artisan app:fetch-weather
```

Планировщик:

```php
Schedule::command('app:fetch-weather')->everyFiveMinutes()->withoutOverlapping();
```

JSON route:

```bash
curl "http://localhost:8080/api/weather-reports?limit=10"
```

Источник данных по умолчанию: Москва, `55.7558, 37.6176`.

## Часть 2 - JS-сниппет

Файл: `snippet/filter.js`

Проверка:

1. Открыть `https://test.amopoint-dev.ru/testzz/testlist.html`.
2. Вставить содержимое `snippet/filter.js` в DevTools Console.
3. При смене `Тип` остаются видимыми только элементы, у которых `name` содержит выбранное значение.

Алгоритм и альтернативы описаны в `snippet/README.md`.

## Бонус - счётчик посещений

Трекер:

```html
<script src="http://localhost:8080/tracker.js"></script>
```

Главная страница `/` уже подключает трекер, поэтому открытие `http://localhost:8080` создаёт визит.

Endpoint:

```text
POST /api/track
```

Статистика:

```text
http://localhost:8080/admin/stats
```

Логин:

```text
admin@example.com / password
```

Графики:

- уникальные посещения по часам за последние 24 часа;
- круговая диаграмма по городам.

## Тесты

```bash
docker compose exec --user "$(id -u):$(id -g)" app php artisan test
```

Тесты используют отдельную БД `amopoint_test`. Если её нет:

```bash
docker compose exec db createdb -U amopoint amopoint_test
```
