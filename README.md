# E-commerce Admin Panel

An admin panel for an online store, built with Laravel 12 and Filament 4. It manages products, orders, customers, coupons and reviews from one place. The customer-facing storefront is not part of this repository yet.

![Dashboard with revenue, orders and low stock alert](docs/screenshots/dashboard.png)

## Features

- **Dashboard:** paid revenue, orders, customers, low stock alert, revenue chart and latest orders
- **Products:** variants with their own price and stock, multiple reorderable images, SEO fields
- **Orders:** order and payment status, tracking number, search and filters
- **Customers, coupons and reviews**
- **Roles and permissions** with Filament Shield

| Products | Orders |
|---|---|
| ![Products](docs/screenshots/products.png) | ![Orders](docs/screenshots/orders.png) |

Data in the screenshots is fictional and comes from `DemoSeeder`.

## Stack

PHP 8.2+, Laravel 12, Filament 4, Livewire 3, Tailwind CSS, MySQL

## Run locally

```bash
git clone https://github.com/Eman-Hjazi/e-commerce.git
cd e-commerce
composer install
cp .env.example .env
php artisan key:generate
```

Set the database connection in `.env`, then:

```bash
php artisan migrate
php artisan storage:link
npm install && npm run build
php artisan make:filament-user    # use an address ending in @example.com
php artisan shield:super-admin
php artisan db:seed --class=DemoSeeder    # optional demo data, local only
php artisan serve
```

Open `http://localhost:8000/admin`.

## Tests

```bash
php artisan test
```
