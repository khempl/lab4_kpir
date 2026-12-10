# Лабораторная работа №4

## Цель работы
Освоить работу с данными через ORM, паттерн «Репозиторий» и механизм миграций на примере предметной области ВКР: фискализация реестров платежей с использованием облачной кассы Orange Data.

## Инструменты
PHP, Laravel, Eloquent ORM, миграции Laravel, SQLite, Git.

## Структура проекта
- `app/Models` — модели PaymentRegistry, Payment, Receipt
- `app/Repositories` — PaymentRepository (CRUD и выборка по статусу)
- `app/Console/Commands/TestRepository.php` — тестовая команда
- `database/migrations` — миграции схемы данных

## Схема данных
```mermaid
erDiagram
    PAYMENT_REGISTRIES ||--o{ PAYMENTS : contains
    PAYMENTS ||--o| RECEIPTS : has
    PAYMENT_REGISTRIES {
        int id PK
        string name
        date registry_date
        string status
    }
    PAYMENTS {
        int id PK
        int payment_registry_id FK
        string payer_name
        decimal amount
        date payment_date
        string status
    }
    RECEIPTS {
        int id PK
        int payment_id FK
        string external_id
        string fiscal_sign
        string status
        timestamp fiscalized_at
    }
```

## Запуск
```
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan repo:test
```

## Результаты
Скриншоты выполнения миграций и тестовой команды приложены ниже.

<img width="974" height="291" alt="image" src="https://github.com/user-attachments/assets/ba1036ea-422d-43dc-809b-773638dc99be" />

<img width="974" height="97" alt="image" src="https://github.com/user-attachments/assets/bb0bcfc2-9a28-4320-bd82-a4d84eb4d4ed" />

<img width="555" height="177" alt="image" src="https://github.com/user-attachments/assets/dd4b3feb-04d3-41d8-8230-42cb36e1595a" />

## REST API (ЛР 5)

Слои приложения: контроллеры (`app/Http/Controllers`), схемы входа и выхода (`app/Http/Requests`, `app/Http/Resources`), сервисы (`app/Services`), репозитории (`app/Repositories`), доменные исключения (`app/Exceptions`).

Запуск: `php artisan serve`, адрес `http://127.0.0.1:8000`.

| Метод | Адрес | Описание |
|---|---|---|
| GET | /api/payments | Список платежей, фильтр `?status=pending` |
| GET | /api/payments/{id} | Один платеж |
| POST | /api/payments | Создание платежа |
| PUT | /api/payments/{id} | Изменение платежа |
| DELETE | /api/payments/{id} | Удаление платежа |
| POST | /api/payments/{id}/fiscalize | Фискализация платежа (создание чека) |

Есть бизнес-правило, что можно фискализировать один раз, поэтому повторный запрос возвращает код 409. 
Для несуществующего платежа возвращается код 404, для неверных данных код 422. 
Ответ облачной кассы Orange Data на этом этапе имитируется

Во всех запросах нужен заголовок `Accept: application/json`.


