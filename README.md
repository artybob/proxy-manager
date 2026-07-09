# Proxy Manager

### Приложение для управления прокси-серверами с автоматической проверкой статуса.

Каждые 5 минут запускается команда proxies:check, которая отправляет все прокси в очередь.

Через интерфейс или API можно проверить конкретный прокси или все сразу.

Внедрён retry механизм	- Каждый прокси проверяется 3 раза с задержкой 5, 10 и 30 секунд между попытками.

Применяется асинхронная обработка - проверка выполняется в фоне через очередь, интерфейс не блокируется.

Для каждого прокси сохраняется статус (Active/Inactive), скорость ответа и время последней проверки.

## Стек

- PHP 8.2, Laravel 12
- Vue 3 (Composition API)
- MySQL 8.0
- Docker & Docker Compose

## Требования

- Docker
- Docker Compose

## Быстрый старт

```bash
git clone <repository-url>
cd proxy-manager
cp .env.docker .env
./deploy.sh
```

# Сборка фронта через скрипт (рекомендуется)

```bash
./frontend-build.sh
```

После запуска откройте: http://localhost:8080

## API Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| `GET` | `/api/proxies` | Получить список всех прокси |
| `POST` | `/api/proxies` | Создать новый прокси |
| `PUT` | `/api/proxies/{id}` | Обновить существующий прокси |
| `DELETE` | `/api/proxies/{id}` | Удалить прокси |
| `POST` | `/api/proxies/{id}/check-status` | Проверить статус конкретного прокси |
| `POST` | `/api/proxies/check-all` | Проверить статус всех прокси |

## Команды

### Ручная проверка всех прокси

```bash
php artisan proxies:check
```

### Запуск тестов
```bash
php artisan test
```

### Запуск воркера (необходим для проверки прокси)
```bash
php artisan queue:work --tries=3 --timeout=60
```








