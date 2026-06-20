# Laravel Auth + CRUD API

This project is trimmed down to a simple API that can be used from another project.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

## Public Endpoints

```text
POST /api/signup
POST /api/login
```

## Protected Endpoints

Send the Sanctum token from login/signup as a bearer token:

```text
Authorization: Bearer YOUR_TOKEN
```

```text
GET /api/me
POST /api/logout
GET /api/students
POST /api/students
GET /api/students/{student}
PUT/PATCH /api/students/{student}
DELETE /api/students/{student}
```

## Request Examples

Signup/login:

```json
{
  "name": "Test User",
  "email": "test@example.com",
  "password": "password123"
}
```

Create/update student:

```json
{
  "name": "Amit",
  "email": "amit@example.com",
  "batch": "Batch A"
}
```
