# dispa

## Роут

### `GET /api/organizations/{inn}`

Возвращает организацию по ИНН (10 или 12 цифр).

- Контроллер: [OrganizationController::getByInn](src/Controller/Api/OrganizationController.php:34)
- Имя роута: `api_organizations_get_by_inn`
- Ограничения: `inn` матчится регуляркой `\d{10}|\d{12}`
- Метод: `GET`

Коды ответа:
- `200` — организация найдена/получена, тело — JSON-представление `Organization`
- `404` — организация в DaData не нашлась (`NotFoundHttpException`)
- `404` (роутинг) — ИНН не прошёл валидацию по regex

Пример:
```bash
curl http://localhost:8080/api/organizations/9701205838
```

## Запуск

### Требования
- Docker / Docker Compose

### Переменные окружения
Основные значения уже лежат в `.env` (MySQL, порты). При необходимости переопределите в `.env.local`.

Ключевые переменные:
- `MYSQL_USER`, `MYSQL_PASSWORD`, `MYSQL_DATABASE`, `MYSQL_ROOT_PASSWORD`
- `MYSQL_PORT` (по умолчанию `3307` на хосте)
- `NGINX_PORT` (по умолчанию `8080`)
- `DADATA_TOKEN`, `DADATA_SECRET`

### Поднять окружение
```bash
docker compose up -d --build
```

Поднимутся 3 сервиса: `dispa_php`, `dispa_nginx`, `dispa_mysql`.

### Установить зависимости и накатить миграции
```bash
docker compose exec php composer install
docker compose exec php bin/console doctrine:migrations:migrate --no-interaction
```

Приложение будет доступно на `http://localhost:${NGINX_PORT:-8080}`.

### Остановить
```bash
docker compose down
```

## Тестирование

Тесты — PHPUnit 12, конфиг в [phpunit.dist.xml](phpunit.dist.xml), бутстрап в [tests/bootstrap.php](tests/bootstrap.php).

Покрытие:
- `tests/Service/Mapper` — маппинг ответа DaData в сущности `Organization` / `Okved`.
- `tests/Service/Provider` — логика «найти в БД или запросить у DaData» (с замоканным `DadataClient`).
- `tests/Fixture/AkTechFixture.php` — реальный слепок ответа DaData для ООО «АК ТЕХ» (ИНН `9701205838`), используется во всех тестах.

### Запуск
```bash
docker compose exec php vendor/bin/phpunit
```

Или конкретный файл:
```bash
docker compose exec php vendor/bin/phpunit tests/Service/Provider/OrganizationProviderTest.php
```

Окружение тестов (`APP_ENV=test`) задаётся из `phpunit.dist.xml` и `.env.test`.
