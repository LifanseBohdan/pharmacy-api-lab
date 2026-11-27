# Лабораторна робота №1 — Аптека (PHP REST API + Python клієнт)

Простий REST API для довідника аптечних препаратів на PHP (`symfony/http-foundation`) та консольний клієнт на Python (`requests`).

## Встановлення залежностей

```bash
composer install
pip install requests
```

## Запуск сервера

```bash
php -S 127.0.0.1:8000 -t public
```

## Доступні маршрути API

- `GET /api/medicines` — список усіх препаратів
- `GET /api/medicines?category=Антибіотики` — фільтрація за категорією
- `GET /api/medicines/{id}` — інформація про препарат за ID (або `404`, якщо не знайдено)

## Запуск клієнта

У новому терміналі (коли сервер уже запущено):

```bash
python client/client.py
```
