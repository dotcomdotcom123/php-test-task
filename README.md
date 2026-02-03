# Тестовое задание: Обработка Webhook платежей

## Задание

С нами интегрируется платёжная система. При пополнении баланса пользователем платёжка отправляет webhook-уведомление на наш сервер:

```
POST /api/webhook/payment
```

Нужно обработать эти уведомления: сохранить информацию о платеже и отобразить на странице.

Платёж может быть успешным или неуспешным (например, недостаточно средств на карте).

**Необходимо:**

1. Принять и обработать входящий webhook
2. Сохранить данные о платеже в БД
3. Вывести список платежей на главной странице `/`

---

## Требования

### Вариант 1: Docker
- Docker
- Docker Compose

### Вариант 2: Локальная установка
- PHP 8.2+
- Composer
- Расширение SQLite для PHP (`extension=pdo_sqlite` и `extension=sqlite3` в php.ini)

---

## Запуск

### С Docker (рекомендуется)

**Запуск одной командой:**
```bash
docker-compose up
```
- **Laravel:** http://localhost:8000
- **Webhook-сервер:** http://localhost:8080 (нажать "Отправить" для отправки webhook)

---

### Без Docker (локальная установка)

```bash
composer install
php artisan migrate
php artisan serve
```

Для тестирования webhook запустить в отдельном терминале:

```bash
cd webhook-server
php -S localhost:8080 server.php
```

- **Laravel:** http://localhost:8000
- **Webhook-сервер:** http://localhost:8080 (нажать "Отправить" для отправки webhook)

---

## Что нужно реализовать

### 1. Миграция
Создать таблицу для хранения данных о платежах.

### 2. Модель
Создать Eloquent модель.

### 3. Контроллер
Обработать входящие данные и сохранить в БД.

### 4. Главная страница
На `/` вывести таблицу с полученными платежами:
- Payment ID
- Статус (success/failed)
- Сумма и валюта
- Дата/время
- Сообщение об ошибке (если есть)

---

## Формат входящих данных

Webhook-сервер отправляет JSON в теле POST-запроса.

**Успешный платёж:**
```json
{
    "event": "payment.success",
    "payment_id": "PAY-000001",
    "status": "success",
    "amount": 1500.50,
    "currency": "RUB",
    "customer_email": "customer@example.com",
    "timestamp": "2024-01-30T12:00:00+03:00"
}
```

**Неуспешный платёж:**
```json
{
    "event": "payment.failed",
    "payment_id": "PAY-000002",
    "status": "failed",
    "error_code": "INSUFFICIENT_FUNDS",
    "error_message": "Недостаточно средств на счёте",
    "amount": 2000.00,
    "currency": "RUB",
    "timestamp": "2024-01-30T12:01:00+03:00"
}
```

---

## Полезные команды

```bash
php artisan make:model Payment -m      # Модель + миграция
php artisan make:controller WebhookController
php artisan migrate
php artisan migrate:rollback
```

---

## Примечания

- CSRF-защита для `/api/webhook/*` уже отключена
- SQLite база создаётся автоматически при миграции
- Роут должен быть в `routes/web.php` (не api.php)

---

**Удачи!**
