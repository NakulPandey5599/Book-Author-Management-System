# Book Author - Setup

## About Project
Book Author is a Laravel-based book management app.
It provides:
- Public pages to browse authors and books
- Admin panel (after login) to manage authors and books (CRUD)
- Seeded demo admin user for quick testing
- used laravel brezze for admin auth 

## Requirements
- PHP 8.2+
- Composer
- MySQL
- Node.js and npm

## Installation
1. Clone the project and open it:
   ```bash
   cd Book_Author
   ```
2. Install dependencies:
   ```bash
   composer install
   npm install
   ```
3. Create environment file:
   ```bash
   cp .env.example .env
   ```
4. Generate app key:
   ```bash
   php artisan key:generate
   ```
5. Update database settings in `.env` (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`).
6. Run migrations and seeders:
   ```bash
   php artisan migrate --seed
   ```
7. Build frontend assets:
   ```bash
   npm run build
   ```

## Run Locally
1. Start Laravel server:
   ```bash
   php artisan serve 
   ```
2. Open: `http://127.0.0.1:8001`

## Admin Login (Seeded)
- Email: `admin@gmail.com`
- Password: `12345678`


## Quick Start

Set up the project, configure the database, and log in as admin. After that, you can add authors and their books.
