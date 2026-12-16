# Class 10 Marksheet Portal

A Laravel 10 web application for publishing and managing Class 10 student marksheets, featuring a public student result portal and an admin management panel.

## Features

- **Public Portal**
  - Search individual student marksheets by roll number (`/`, `/marksheet/{rollNumber}`)
  - Browse class results (`/results`)
- **Admin Panel** (`/admin`)
  - Admin authentication (`/admin/login`)
  - Dashboard overview (`/admin/dashboard`)
  - Manage students (`/admin/students`), subjects (`/admin/subjects`), and student marks (`/admin/marks`)

## Tech Stack

- **Backend:** PHP 8.1+, Laravel 10
- **Database:** MySQL / MariaDB
- **Frontend:** Blade templates with Bootstrap 5 (CDN)

## Local Setup

1. **Install PHP dependencies**
   ```bash
   composer install
   ```

2. **Configure environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Update the `DB_*` variables in `.env` (defaults expect MySQL database `first_ai` on `127.0.0.1:3306` with user `root`).

3. **Set up the database**
   Create the `first_ai` database in MySQL, then either:
   - Run migrations and seeders:
     ```bash
     php artisan migrate --seed
     ```
   - Or import `database/first_ai.sql`.

4. **Run the development server**
   ```bash
   php artisan serve
   ```
   Visit `http://127.0.0.1:8000` for the public portal and `http://127.0.0.1:8000/admin/login` for the admin panel.

## Default Seeded Credentials & Sample Data

- **Admin login:** `admin@school.test` / `Admin@123`
- **Sample student roll numbers:** `1001` – `1020`
