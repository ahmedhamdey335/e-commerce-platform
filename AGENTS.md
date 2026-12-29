---
description: Engineering, testing, security, and portfolio-alignment guardrails for e-commerce-platform.
---

# E-Commerce Platform Engineering Rules

## 1. Stack & Career Alignment
- Stay strictly within Ahmed's two locked delivery lanes: **Laravel/PHP** (backend/APIs/services) and **React 19 / Next.js / TypeScript / Tailwind CSS v4** (frontend). Do not introduce Vue, Svelte, Nuxt, NestJS, Django, or Go.
- Target architecture: **Path A — Inertia.js v2 + React 19 + TypeScript + Tailwind CSS v4** (Modern Monolith) deployed on a **Single VPS (Docker + Caddy/Nginx)**.
- Keep `orders.total_price` as `decimal(10, 2)` dollars while exposing `total_cents` in API resources for unambiguous integer-cent interoperability.
- Keep shared business rules (checkout, pricing, order status transitions, cancellation, catalog queries, analytics) inside `app/Services/` rather than duplicating logic across Web and API controllers.
- Follow **Modern Web Guidance** for UI primitives (adaptive `color-scheme: light dark`, native `<dialog>` via refs, Popover API with `useId()`, explicit image dimensions + `fetchpriority`/`loading`, semantic landmarks, `:focus-visible`).

## 2. Docker & Testing Safety
- Keep `force="true"` on **both `<server>` and `<env>`** tags in `phpunit.xml` so `docker compose exec app php artisan test` always runs against SQLite `:memory:` and `APP_ENV=testing` instead of wiping local dev MySQL and failing CSRF tests with HTTP 419 (Laravel's `Env::get()` reads `$_SERVER` before `$_ENV`/`getenv()`, so `<env force="true">` alone is bypassed by Docker container env vars).
- Before finishing any PHP change, run both `php artisan test` and `./vendor/bin/pint --test app/ database/ routes/ tests/`.

## 3. MySQL 8.0, Concurrency & Inventory Safety
- Never drop a composite index whose leftmost column is a foreign key in a migration's `down()` method without first restoring a single-column backing FK index (SQLite hides `SQLSTATE[HY000]: 1553`).
- Always lock customer `cart_items` and sorted `products` rows (`orderBy('id')->lockForUpdate()`) inside `DB::transaction()` for checkout and cancellation flows, and enforce terminal `cancelled` / `delivered` state transitions.

## 4. Nginx, Caching & Stateless Endpoints
- In `nginx/conf.d/default.conf`, any `location` block that uses `add_header` must re-declare all 4 server-level security headers (`X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`, `Permissions-Policy`) and must not combine `expires` with `add_header Cache-Control`.
- Strip Laravel cookie/session/CSRF middleware from publicly cached or health endpoints (`/sitemap.xml`, `/ready`) and cache host-agnostic paths rather than absolute `route()` URLs.
- Reject SVG file uploads on product images (raster only) and guard scalar query/form inputs against array payloads before string normalization.
