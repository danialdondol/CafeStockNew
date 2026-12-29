# CaféStock

CaféStock is a café kitchen inventory web application built with Laravel 10, PHP 8.3, MySQL and Bootstrap 5. It tracks ingredients, stock movements, expiry dates and purchase orders for a small café kitchen.

## Features

- **Authentication** — login, register, logout (Laravel UI)
- **Dashboard** — total ingredients plus expired, expiring soon and low stock counts
- **Categories** — add, edit, delete (protected while ingredients still use the category); the ingredient count links to the filtered Ingredients list
- **Suppliers** — add, edit, delete (protected while ingredients still use the supplier)
- **Ingredients** — full CRUD with search, category, supplier, expiry month and status filters, and a computed status badge (Expired, Expiring soon, Low stock, OK)
- **Stock log** — record stock In/Out through a transactional `StockService`, filter by ingredient or type, export to PDF
- **Reports** — status summary cards and one filtered, paginated table (status, category, days)
- **Purchase orders** — generate Draft orders from low stock items (grouped by supplier), edit drafts, approve, receive deliveries into stock, download PDF; a scheduled command creates drafts daily at 07:00
- **Profile** — update name, email and password

## Requirements

- PHP 8.3 with the usual Laravel extensions (`pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `zip`, `gd`)
- Composer
- Node.js and npm
- MySQL 8 (Laragon, XAMPP or similar)

## Setup

```bash
git clone https://github.com/danialdondol/CafeStockNew.git
cd CafeStockNew

# Laravel 10 is end-of-life, so Composer blocks installs by default
composer config policy.advisories.block false
composer install

cp .env.example .env
php artisan key:generate

npm install
npm run build
```

Create a MySQL database named `cafestocknew` (or change `DB_DATABASE` in `.env`), then:

```bash
php artisan migrate --seed
```

Point your web server at the `public` folder (with Laragon the project is served at `http://cafestocknew.test`), or run:

```bash
php artisan serve
```

## Default login

| Email | Password |
|---|---|
| `admin@cafestock.test` | `cafestock123` |

The seeder uses dates relative to the day you run it, so ingredient statuses change over time. Run `php artisan migrate:fresh --seed` to reset the sample data.

## Scheduled task

Generate Draft purchase orders for low/expired items every morning:

```bash
php artisan po:generate-drafts
```

The same command is scheduled daily at 07:00 in `app/Console/Kernel.php` (run `php artisan schedule:work` locally).

## Tests

Tests run against an in-memory SQLite database (configured in `phpunit.xml`), so they never touch your MySQL data.

```bash
php artisan test
```
