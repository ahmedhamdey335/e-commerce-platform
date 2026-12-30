# E-Commerce Platform (Multi-Vendor Marketplace & REST API)

[![CI](https://github.com/ahmedhamdey335/e-commerce-platform/actions/workflows/ci.yml/badge.svg)](https://github.com/ahmedhamdey335/e-commerce-platform/actions/workflows/ci.yml)

> **Role:** Full-Stack E-Commerce Systems Engineer (B.Sc. Commerce — Business Administration)

## Business Value & Use Case

A production-structured multi-vendor platform engineered for online marketplaces and growing stores that need strict **Customer / Seller / Admin** permission isolation, reliable **stock-locked checkout**, real-time low-stock visibility, and a clean API (`docs/API_ENDPOINTS.md` + Postman collection) ready to power web storefronts, mobile apps, or external ERP/shipping integrations.

Built with **Laravel 12**, **Inertia.js v2**, **React 19**, **TypeScript**, **Tailwind CSS v4**, **Sanctum**, **MySQL 8.0**, **Redis 7**, and **Docker**. It serves **3 user roles** (Customer, Seller, Admin) across a modern Inertia/React storefront & role dashboards plus a Sanctum-authenticated JSON REST API.

> **Architecture:** Modern Monolith (**Path A — Inertia.js v2 + React 19 + TypeScript + Tailwind v4**) with shared domain logic in `app/Services/` (`CheckoutService`, `OrderStatusService`, `OrderCancellationService`, `ProductCatalogService`, `SellerAnalyticsService`, `AdminAnalyticsService`). See [docs/INERTIA_MIGRATION_ROADMAP.md](docs/INERTIA_MIGRATION_ROADMAP.md).

## User Roles & Capabilities

| Role | Web Portal | Capabilities |
|------|------------|--------------|
| **Customer** | Storefront (`/`, `/products`, `/cart`, `/checkout`, `/orders`, `/account/addresses`) | Browse/search/filter/sort catalog, manage shopping cart, saved shipping addresses CRUD, transactional checkout, order tracking, cancel pending orders |
| **Seller** | SellerHub (`/seller/dashboard`, `/seller/products`, `/seller/orders`) | Self-registration as seller, SQL-aggregated revenue & low-stock analytics, full product CRUD with image upload & unique slugs, view customer orders containing their inventory |
| **Admin** | Admin Control Room (`/admin/dashboard`, `/admin/categories`, `/admin/products`, `/admin/orders`, `/admin/users`) | Platform revenue & role analytics, full category CRUD, full product moderation, order inspection & status workflow (with automatic stock restoration on cancellation), user role management |

## Launch Categories (Seeded)

1. **Electronics & Audio** — Smartphones, ANC headphones, smartwatches, portable Hi-Fi speakers
2. **Computers & Accessories** — OLED ultrabooks, mechanical keyboards, ergonomic mice, USB-C docks
3. **Home & Living** — Smart desk lighting, precision pour-over kettles, ergonomic chairs, ceramic sets
4. **Fashion & Apparel** — Weatherproof commuter jackets, merino knitwear, laptop backpacks, sneakers
5. **Sports & Fitness** — Cork yoga mats, adjustable dumbbells, insulated bottles, percussion massagers
6. **Beauty & Personal Care** — Ceramide serums, sonic facial brushes, hair elixirs, travel grooming kits

## Seeded Launch Accounts

All seeded accounts use the password: `password`

| Role | Name | Email |
|------|------|-------|
| **Admin** | Admin User | `admin@example.com` |
| **Seller 1** | NovaTech Store | `seller1@example.com` |
| **Seller 2** | UrbanCraft Living | `seller2@example.com` |
| **Seller 3** | PeakActive Studio | `seller3@example.com` |
| **Customer 1** | Alex Morgan | `customer@example.com` |
| **Customer 2** | Samira Hassan | `customer2@example.com` |

## Performance & Production Architecture

- **Database Indexing**: Dedicated composite and single-column indexes across `products`, `orders`, `order_items`, `category_product`, and `users`.
- **N+1 Prevention & Caching**: Eager-loaded relationships across storefront, cart, checkout, and dashboards; cached layout categories and homepage catalog with automatic model-event invalidation.
- **Transactional Inventory Safety**: Pessimistic row-level locking (`lockForUpdate()`) during web & API checkout and idempotent stock restoration on order cancellation.
- **Nginx & Static Delivery**: Gzip compression, immutable 1-year caching for Vite fingerprinted `/build/` assets, 30-day caching for `/storage/` uploads, and security headers.
- **Modern Web Standards**: Adaptive `color-scheme: light dark` theming with FOUC prevention, native `<dialog>` confirmations, semantic landmarks & skip links, `fetchpriority="high"` on LCP images, `loading="lazy"` + explicit dimensions on below-the-fold cards, and `content-visibility: auto`.

## Quick Start (Docker)

```bash
git clone https://github.com/ahmedhamdey335/e-commerce-platform.git
cd e-commerce-platform
cp .env.example .env
docker compose up -d
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate --seed
docker compose exec app php artisan storage:link
```

## Running Tests & Checks

```bash
# Backend (PHPUnit + Pint)
php artisan test
./vendor/bin/pint --test app/ database/ routes/ tests/

# Frontend (TypeScript + Vitest + Vite production build)
npm run typecheck
npm test
npm run build
```
