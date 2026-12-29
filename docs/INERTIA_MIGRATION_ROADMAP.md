# Inertia.js v2 + React 19 + TypeScript Migration Roadmap (Path A)

This roadmap documents the approved **Path A (Modern Monolith)** migration from Laravel Blade (`58` web routes, `18` Web controllers, `43` Blade files) to **Inertia.js v2 + React 19 + TypeScript + Tailwind CSS v4**, deployed on a **Single VPS (Docker + Caddy/Nginx)**.

- **Baseline Tag:** `v1.0-blade-baseline`
- **Portfolio Strategy:** Complements `giftopia` (Decoupled Headless Next.js + Laravel API) by proving a second production pattern: **Modern Laravel Monolith (Inertia v2 + React 19 + TS)**.
- **Schema Decision:** Keep `orders.total_price` as `decimal(10, 2)` dollars while exposing `total_cents` in API resources for unambiguous integer-cent interoperability.

---

## Phase 0 — Shared Domain Layer (`app/Services/`)

Extract duplicated business rules out of `Web\*` and `Api\*` controllers before migrating UI slices:

| Service | Responsibility |
| :--- | :--- |
| `CheckoutService` | Unifies Web and API checkout onto `PricingService` (tax + shipping rules), deterministic `lockForUpdate()` on `cart_items` + sorted `products`, and optional inline address creation inside one DB transaction. |
| `OrderStatusService` | Eliminates duplicated admin order-status transaction logic between Web and API; enforces terminal `cancelled` / `delivered` guards and idempotent stock restoration. |
| `OrderCancellationService` | Shared customer pending-order cancellation with row locking and catalog cache invalidation. |
| `ProductCatalogService` | Unified filtering (`category`, `seller`, `search`, `min_price`, `max_price`, `in_stock`, `sort`), pagination, and `relatedProducts`. |
| `SellerAnalyticsService` | SQL-aggregated SellerHub KPIs (revenue excluding cancelled orders, units sold, low-stock alerts). |
| `AdminAnalyticsService` | Platform-wide revenue, role counts, order status breakdown, and top categories. |

---

## Phase 1A — Incremental Inertia v2 + React 19 + TypeScript Slices

Blade and Inertia coexist route-by-route so every slice ships safely without big-bang breakage.

### Setup
- Install `inertiajs/inertia-laravel` + `laravel/wayfinder` (or `tightenco/ziggy`).
- Install `@inertiajs/react`, `react`, `react-dom`, `typescript`, `@vitejs/plugin-react`, `lucide-react`, `vitest`, `@testing-library/react`.
- Replace `View::composer('layouts.app')` with `HandleInertiaRequests::share()` (`auth.user`, `flash`, `cartCount`, cached `layoutCategories`).
- Maintain a single root Blade shell `resources/views/app.blade.php` with `resources/js/app.tsx` and `tsconfig.json`.

### Slices & Modern Web Guidance Carryover

Retrieve each verified guide before implementing its slice:
`npx -y modern-web-guidance@latest retrieve "<id>"`

| Slice | Routes / Pages | Verified Modern Web Guidance IDs |
| :--- | :--- | :--- |
| **1. Layouts & Primitives** | `StorefrontLayout`, `SellerLayout`, `AdminLayout`, `ThemeToggle`, `ConfirmDialog` (`dialogRef.current?.showModal()`), `NavbarPopover` (`useId()`), `DataTable`, `ProductCard` | `same-document-transitions`, `css-layout` |
| **2. Auth & Account** | `Auth/Login`, `Auth/Register`, `Auth/ForgotPassword`, `Auth/ResetPassword`, `Account/Profile`, `Account/Addresses` | `autofill-sign-in-form`, `autofill-sign-up-form`, `autofill-address-form`, `validate-input-after-interaction` |
| **3. Customer Storefront** | `Home`, `Products/Index`, `Products/Show`, `Cart/Index`, `Checkout/Index`, `Checkout/Success`, `Orders/Index`, `Orders/Show` | `group-element-transitions`, `faster-spa-view-transitions`, `optimize-image-priority`, `skeleton`, `performance`, `autofill-payment-form` |
| **4. SellerHub** | `Seller/Dashboard` (`Inertia::defer()`), `Seller/Products/*`, `Seller/Orders` | `responsive-table`, `sortable-table`, `tabs` |
| **5. Admin Control Room** | `Admin/Dashboard` (`Inertia::defer()`), `Admin/Products/*`, `Admin/Categories/*`, `Admin/Orders/*`, `Admin/Users` | `responsive-table`, `sortable-table`, `tabs` |
| **6. Cleanup, Tests & CI** | Remove legacy 42 Blade views + `resources/js/app.js`, migrate Web tests to `AssertableInertia` + Vitest, add optional Inertia SSR service in `docker-compose.yml`, expand `.github/workflows/ci.yml` with `tsc --noEmit`, `vitest`, and `npm run build` | — |

---

## Phase 2 — Live Demo & Portfolio Sync

- Deploy live demo on a **Single VPS (Docker + Caddy/Nginx)** and set `homepageUrl` on `ahmedhamdey335/e-commerce-platform`.
- Capture 3–4 screenshots (Storefront, Checkout, SellerHub, Admin Control Room) for `README.md`.
- Update `Portofolio` (`src/config/site-config.ts`, `src/content/dictionaries.ts` EN/AR, `src/components/sections/case-studies.tsx`) with `ecommerceLiveUrl` and updated architecture tags.
