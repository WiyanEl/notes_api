# Notes API

API untuk registrasi, login, dan mengelola catatan (notes). Dibuat dengan Laravel.

---

## 🚀 Stack Used

- **Framework:** Laravel 12
- **Language:** PHP 8.2
- **Database:** PosgreSql
- **Tooling:** Laravel Artisan, Postman for API testing

---

## 📂 Features

- JWT Authentication
- CRUD Notes

## ⚙️ How to Run It Locally

```bash
### 1. Clone or Download
git clone https://github.com/WiyanEl/notes_api.git
cd notes_api

### 2. Install Dependencies

composer install

### 3. Setup 

cp .env.example .env
php artisan key:generate

- PostgreSql Setup
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=notes_api
DB_USERNAME=postgres
DB_PASSWORD=root

### 4. Run Migrations

php artisan migrate

### 5. Start Server

php artisan serve

### 6. API Endpoints

- Authentication
  POST  : /api/register
  POST  : /api/login
  GET   : /api/me
  POST  : /api/logout

- Notes
  POST : /api/notes
  GET : /api/notes
  UPDATE : /api/notes/{id}
  PATCH : /api/notes/{id}
  DELETE : /api/notes/{id}

### 7. Headers API

Content-Type:application/json
Accept:application/json

### 8. Authorization
Bearer Token