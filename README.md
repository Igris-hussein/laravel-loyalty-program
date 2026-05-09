# BabiBeauty — Customer Loyalty and Rewards API

Laravel 12 application providing a REST API under `/api/v1` (Laravel Sanctum bearer tokens) and a Blade admin back office under `/admin`.

## Requirements

- PHP 8.2+
- Composer
- MySQL 8+ (recommended) or SQLite for local development

## Setup

```bash
cd code
cp .env.example .env
php artisan key:generate
```

Configure the database in `.env`. For MySQL (per project requirements):

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=babibeauty_loyalty
DB_USERNAME=root
DB_PASSWORD=
```

Optional:

```
LOYALTY_SINGLE_REDEMPTION_PER_REWARD=false
```

Then:

```bash
php artisan migrate --seed
php artisan serve
```

- API base URL: `http://localhost:8000/api/v1`
- Admin UI: `http://localhost:8000/admin/dashboard` (after login)

## Default admin account (from seeder)

| Field | Value |
| --- | --- |
| Email | `admin@babibeauty.test` |
| Password | `password` |

Change this password before deploying to production.

## Postman

Import `docs/postman_collection.json`. Set environment variables:

- `base_url` = `http://localhost:8000/api/v1`
- `token` = filled automatically by the Login request Tests script when you run Login successfully.

## Authentication behaviour

- **API:** Register and Login return a Sanctum `token` plus a `user` object. Send `Authorization: Bearer {token}` on protected routes.
- **Login** revokes all previous tokens for that user, then issues a new one.
- **Logout** supports both `POST` and `DELETE` on `/api/v1/logout`.
- **Admin UI:** Session-based login at `/login` using the same `users` table. Only users with `is_admin = true` may access `/admin/*`.

## Running tests

```bash
php artisan test
```

Tests use an in-memory SQLite database.

## Branches

Use `main` for production-ready code and `develop` for active work, as described in the requirements document.

## Deliverables checklist

See the project `requirements/REQUIREMENTS.md` (section 13). This repository includes migrations, seeders, API, admin dashboard, Postman export, and `docs/erd.png`.
