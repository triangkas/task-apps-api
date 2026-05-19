## Introduction

- Laravel 12 
- PHP 8.2 - 8.5
- DB MySQL

## Getting Started

- composer install
- generate file .env or copy from file .env.example and comfiguration with database
- php artisan key:generate
- php artisan migrate
- php artisan serve

## Endpoint

- `GET /api/task` => Menampilkan semua data task dengan default 10 limit data
- `GET /api/task/{id}` => Menampilkan detail data dari id
- `POST /api/task` => Proses create data
- `POST /api/task/{id}/status` => Proses update status
- `PATCH /api/task/{id}` => Proses update data
- `DELETE /api/task/1` => Proses delete data

