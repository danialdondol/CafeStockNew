# CaféStock

A small web application that helps a café kitchen track its ingredients — what is in stock, what is running low, and what is about to expire.

Built with **Laravel 10**, **MySQL** and **Bootstrap 5** for a university group project. All data is fake.

---

## What it does

- **Login** — register, login and logout. Every other page requires a login.
- **Categories and Suppliers** — full add / view / edit / delete.
- **Ingredients** — name, unit, quantity, low-stock level, expiry date, category and supplier.
- **Stock log** — record stock in and stock out. The ingredient's quantity updates automatically.
- **Status badges** — Expired (red), Expiring soon (yellow, within 7 days), Low stock (orange).
- **Search and filter** — by name, category, supplier and status.
- **PDF export** — the stock list, with quantities, expiry dates and status.
- **Dashboard** — total ingredients, low-stock count, expiring-soon count, and the five most recent stock records.

---

## Requirements

| Tool | Version | Notes |
| --- | --- | --- |
| PHP | **8.3.x** | Course minimum. Laravel 10 supports 8.1–8.3 — do not use 8.4 |
| Composer | any recent version | Installed with Laragon |
| MySQL | 5.7+ / MariaDB 10.3+ | Run through Laragon |
| Laragon | any | Runs PHP, MySQL and Composer together |
| Git | any | |
| **Google Chrome** | latest | The course requires Chrome for development and testing |

Check your version before you start:

```
php -v
```

It must say **PHP 8.3.x**. If it shows 8.1 or 8.2, switch it in Laragon: **Menu → PHP → Version → 8.3.x**, then restart Laragon.

---

## Setup — first time on your laptop

Follow these **in order**. Step 2 is not optional and the order matters.

### 1. Clone the project into Laragon's `www` folder

```
cd C:\laragon\www
git clone -b develop https://github.com/danialdondol/cafestock.git
cd cafestock
```

### 2. Allow Laravel 10 to install

```
composer config policy.advisories.block false
```

> **Why?** Laravel 10 is past end-of-life, so Composer now refuses to install it by default because of known security advisories. This line tells Composer to go ahead for this project only. Skip it and the next command fails with *"Your requirements could not be resolved to an installable set of packages."*

### 3. Install the PHP packages

```
composer install
```

> This downloads Laravel and everything it needs into a `vendor` folder. It takes a minute. That folder is **never** committed to GitHub.

### 4. Build the front-end assets

```
npm install
```

```
npm run build
```

> **Why?** The layout loads Bootstrap 5 through Vite. The `public/build` folder is not committed — so a fresh clone has **no CSS** until you build it. Skip this step and your pages will either look completely unstyled or fail with *"Vite manifest not found"*.
>
> You run this **once per laptop**. Run `npm run build` again only if you change something in `resources/sass/`.

### 5. Create your private environment file

```
copy .env.example .env
```

This gives you your own `.env`. It is ignored by Git — each person has their own, and it never goes to GitHub.

### 6. Generate your application key

```
php artisan key:generate
```

You should see *"Application key set successfully."*

### 7. Create your database

In Laragon, click **Database** (opens phpMyAdmin) → **New** → name it `cafestock` → **Create**.

Then open `.env` in VS Code and check these lines:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cafestock
DB_USERNAME=root
DB_PASSWORD=
```

An empty password is normal on a default Laragon install.

### 8. Build the tables and load the demo data

```
php artisan migrate --seed
```

You should see 8 migrations finish, then:

```
Seeded 5 categories, 3 suppliers, 15 ingredients, 20 stock records.
Demo login: demo@cafestock.test / cafestock123
```

### 9. Run it

Click **Start All** in Laragon, then open the project in your browser at the address Laragon shows next to it — usually `http://cafestock.test`.

Alternatively run `php artisan serve` and open `http://127.0.0.1:8000`.

---

## Demo account

| | |
| --- | --- |
| **Email** | `demo@cafestock.test` |
| **Password** | `cafestock123` |

Load the fake data at any time:

```
php artisan migrate:fresh --seed
```

That drops every table, rebuilds it, and fills it with 5 categories, 3 suppliers, 15 ingredients and 20 stock records.

> **This wipes everything**, including any account you registered yourself. The demo account above is recreated each time.

The seeded data is chosen so every status badge appears: 2 expired, 5 expiring soon, 3 low stock, 5 normal.

---

## Working on the project

**Use the `develop` branch. Never push to `main`.**

```
git checkout develop
git pull
git checkout -b feature/your-task
```

Make your changes, then:

```
git add .
git commit -m "Describe what you did"
git push -u origin feature/your-task
```

Then open a pull request **into `develop`** on GitHub. Fill in the template. Someone else reviews it and merges it with **Squash and merge**.

Branch prefixes: `feature/`, `fix/`, `docs/`.

Read **[CONVENTIONS.md](CONVENTIONS.md)** before your first pull request — it covers naming, routes, controller comments and which files belong to whom.

---

## Troubleshooting

| Problem | Fix |
| --- | --- |
| `Your requirements could not be resolved...` | You skipped step 2. Run `composer config policy.advisories.block false`, then `composer install` again |
| `Could not open input file: artisan` | You are in the wrong folder. `cd C:\laragon\www\cafestock` |
| `Vite manifest not found` | You skipped step 4. Run `npm install`, then `npm run build` |
| Pages look plain, no colours | Same cause — the CSS was never built. Do step 4 |
| `SQLSTATE[HY000] [1049] Unknown database 'cafestock'` | The database does not exist yet — do step 7 |
| `No application encryption key has been specified` | Do step 6: `php artisan key:generate` |
| Composer warns about 5 security advisories | Expected. Laravel 10 is end-of-life; the project is pinned to it deliberately |
| `LF will be replaced by CRLF` warning | Harmless Windows line-ending notice. Ignore it |
| `php -v` shows 8.1 or 8.2 | Wrong PHP version — Laragon → Menu → PHP → Version → 8.3.x, then restart |
| `'php' is not recognized` | You're in VS Code's terminal. Use Laragon's Terminal instead |

---

## Team

| Member | Role |
| --- | --- |
| 1 | Backend lead and project manager — repository, database design, authentication |
| 2 | Interface and navigation — layout, navbar, badges, dashboard |
| 3 | Ingredients, categories and suppliers — CRUD, validation, search, status rule |
| 4 | Stock log and PDF export |
| 5 | Documentation, testing and slides |

---

<sub>Built with [Laravel 10](https://laravel.com). Laravel is open-source software licensed under the [MIT license](https://opensource.org/licenses/MIT).</sub>
