# Web Shop

**English** | [Русский](README.ru.md)

An online marketplace built with Laravel. Stores list products and process orders. Buyers search the catalog, fill a cart and pay from an in-app balance.

## What it does

- **Buyer:** searches and sorts products, browses categories, manages a cart, places and cancels orders.
- **Store:** adds and edits products with images, sees its orders and moves them from pending to processing and complete.
- **Balance:** both sides see a history of payments, refunds and deposits. The money is simulated, and no real payment system is connected.

## Engineering highlights

- **Stock under concurrent requests:** adding to the cart reserves the product inside a database transaction with row locks (`lockForUpdate`), so two buyers cannot take the last item.
- **Access rules in one place:** Laravel policies check who can edit a product, change a cart or manage an order. Store pages also have role middleware.
- **Thin controllers for cart and orders:** the logic lives in `CartService` and `OrderService` behind interfaces, and errors are domain exceptions.
- **Clear order states:** order statuses, product statuses and roles are PHP enums, and only pending or processing orders can be cancelled.

## Stack

PHP 8.3+, Laravel 13, PostgreSQL or SQLite · Blade, Tailwind CSS, Alpine.js, Vite · PHPUnit

## Run locally

Requires PHP 8.3+, Composer and Node.js. SQLite is used by default.

```bash
git clone https://github.com/Aldik1111/web-shop.git
cd web-shop
composer run setup
php artisan storage:link
```

Products need a category, and there is no category form yet, so add one from the console:

```bash
php artisan tinker --execute="DB::table('categories')->insert(['name' => 'Books', 'description' => 'Printed and digital books']);"
```

Start the app:

```bash
php artisan serve
```

Open http://localhost:8000 and register twice: once as a store to add products, once as a user to buy them.

To use PostgreSQL, set `DB_CONNECTION=pgsql` and the other `DB_*` values in `.env`, then run `php artisan migrate`.

## Project status

A learning project. The automated tests cover sign-in and profile pages; cart and order logic is not covered yet.
