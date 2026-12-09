# Pizzeria backend

API-only Laravel 12 backend for the pizzeria menu and its admin area. The React SPA lives in `pizzeria-frontend`.

## Requirements

- PHP 8.2 – 8.4 (pinned in `composer.json`). PHP 8.5+ emits framework deprecations, and on PHP 8.6 the session handlers trigger a warning that Laravel turns into a 500 at login.
- Composer
- SQLite (default) or any database supported by Laravel

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate:fresh --seed
php artisan storage:link
php artisan serve --port=8000
```

## Environment

| Variable | Purpose |
|---|---|
| `APP_URL` | Base URL used to build `image_url` (`http://localhost:8000` in dev) |
| `SANCTUM_STATEFUL_DOMAINS` | SPA origins allowed to use cookie auth (`localhost:5173,127.0.0.1:5173` in dev) |
| `ADMIN_EMAIL`, `ADMIN_PASSWORD` | Admin user created by the seeder. If either is empty the admin is not seeded |

## Production

Serve the built SPA from the same origin as the API: a reverse proxy serves `pizzeria-frontend/dist` and forwards `/api` and `/sanctum` to Laravel. Same-origin requests keep the session cookie same-site, so CORS is not needed and `config/cors.php` keeps `supports_credentials` false.

`.env` for that setup:

```
APP_URL=https://your-domain
SESSION_DOMAIN=null
SESSION_SECURE_COOKIE=true
SANCTUM_STATEFUL_DOMAINS=your-domain
```

`APP_URL` must be the public origin: it builds `image_url` through `Storage::url`.

For a different-origin setup, set `supports_credentials => true` in `config/cors.php`, `SESSION_DOMAIN=.your-domain`, `SESSION_SAME_SITE=none`, and add the SPA origin to `SANCTUM_STATEFUL_DOMAINS`.

## Commands

```bash
./vendor/bin/pest                 # tests (in-memory SQLite)
./vendor/bin/phpstan analyse      # Larastan, level 8
./vendor/bin/pint --test          # code style
```

## Domain

- `categories` belong to a section (`pizzas`, `appetizers`, `desserts`, `beverages`, enum `App\Enums\MenuSection`).
- `products` belong to a category. Prices are integer cents. `format` and `abv` are allowed only for beverages.
- `ingredients` carry allergens. Products also have manual allergens. The final allergen list is the union of both (`Product::allergenList()`).
- A white category (`is_white`) cannot contain ingredients flagged `is_tomato`.
- `allergens` are the EU-14, seeded and read-only.
- Deleting a category or ingredient that is in use returns 409.

## API

All routes are under `/api/v1` and return JSON (`{data: ...}` for resources, `{message, errors?}` for errors).

| Method | Path | Notes |
|---|---|---|
| GET | `/menu` | Public. Sections, categories, products and allergens in one call |
| POST | `/auth/login` | Sanctum SPA login. Call `GET /sanctum/csrf-cookie` first. Throttled to 5/min |
| POST | `/auth/logout` | 204 |
| GET | `/auth/me` | Current user or 401 |
| GET, POST, GET/PUT/DELETE `{id}` | `/admin/categories` | Admin only |
| GET, POST, GET/PUT/DELETE `{id}` | `/admin/ingredients` | Admin only |
| GET | `/admin/allergens` | Admin only |
| GET, POST, GET/PUT/DELETE `{id}` | `/admin/products` | Admin only. Index filters: `section`, `category_id`, `search`, `page` |
| POST, DELETE | `/admin/products/{id}/image` | Admin only. Multipart `image`: jpg/png/webp, max 2 MB |

Error codes: 401 unauthenticated, 403 not admin, 404 not found, 409 conflict or resource in use, 419 missing CSRF token, 422 validation, 429 throttled.
