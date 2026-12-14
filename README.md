# QuickStay — Mindoro Boarding House Rental & Management Platform

**QuickStay** is a production-oriented **boarding house rental marketplace and property management system** built exclusively for **Oriental Mindoro and Occidental Mindoro, Philippines** — supporting **private rooms, shared rooms, dormitories, and individual bedspaces** (never hotels, resorts, or short-stay vacation rentals).

---

## Core Platform Architecture

### Technology Stack
- **Backend Framework:** Laravel 12 (PHP 8.2+)
- **Primary Database:** Supabase PostgreSQL (`pgsql`) / PostgreSQL 16 (with SQLite in-memory test driver for automated PHPUnit verification)
- **Media Storage:** `SupabaseStorageService` (uploads to Supabase Storage `quickstay-media` bucket when `SUPABASE_URL` & `SUPABASE_SERVICE_ROLE_KEY` are configured, with local public disk fallback)
- **Frontend UI:** Server-rendered Blade templates styled with Tailwind CSS, Warm Ivory (`#FAF8F3`) & Champagne Gold (`#C99642`) design system, Lucide SVG icons (`x-icon`), Alpine.js reactivity, and Leaflet (`Mindoro` geolocation map & pin picker)
- **Navigation & Mobile UX:** Desktop header navigation + Workspace sidebars + strict **menu-free mobile header** (zero hamburger icon) paired with role-scoped **5-item persistent mobile bottom navigation docks**

---

## Covered Regions (Mindoro, Philippines)
Configured via [`config/mindoro.php`](config/mindoro.php) and [`app/Support/Mindoro.php`](app/Support/Mindoro.php):
- **Oriental Mindoro (15 LGUs):** Calapan City, Puerto Galera, Baco, San Teodoro, Naujan, Victoria, Socorro, Pola, Pinamalayan, Gloria, Bansud, Bongabong, Roxas, Mansalay, Bulalacao
- **Occidental Mindoro (11 LGUs):** Mamburao, San Jose, Sablayan, Abra de Ilog, Calintaan, Looc, Lubang, Magsaysay, Paluan, Rizal, Santa Cruz

---

## User Roles & RBAC Isolation
Roles & granular permissions are managed via [`RbacAndCatalogSeeder`](database/seeders/RbacAndCatalogSeeder.php), [`RoleMiddleware`](app/Http/Middleware/RoleMiddleware.php), [`PermissionMiddleware`](app/Http/Middleware/PermissionMiddleware.php), and [`HasQuickStayRbac`](app/Models/Concerns/HasQuickStayRbac.php):

1. **Tenant / Room Seeker (`renter` / `tenant`):**
   - Search & filter by province, municipality, barangay, monthly budget, room type, gender policy, move-in date, curfew, and utilities (`Wi-Fi`, `Electricity`, `Water`, `Aircon`, `Furnished`)
   - Save favorite boarding houses, submit structured room/bedspace applications, manage reservation holds, inspect active rental contracts, submit monthly rent payment proofs, request maintenance, submit support tickets, and message landlords directly
2. **Boarding House Owner (`owner`):**
   - List boarding houses across Oriental & Occidental Mindoro with interactive map pin picker, cover & gallery photos, house rules, curfew, deposit, advance months, and utility policies
   - Manage rooms (`rooms`) & individual bedspaces (`bedspaces`) with capacity enforcement and availability sync (`available`, `partial`, `reserved`, `full`, `maintenance`)
   - Review tenant applications (approve/reject), confirm reservations, assign tenants & activate contracts (`RentalWorkflowService`), process move-out (restoring bedspace availability), generate monthly invoices (`BillingService`), verify tenant payment proofs or record manual cash/e-wallet receipts, track property expenses, handle maintenance requests, review financial reports, and submit owner verification documents
3. **System Administrator (`admin`):**
   - Moderate boarding house listings (`approve`, `feature`, `reject`, `delete`), review owner ID verifications, oversee platform rentals/payments/complaints, moderate tenant reviews, view Mindoro analytics, suspend/restore non-super-admin accounts, and configure platform policies
4. **Super Administrator (`super_admin`):**
   - Inherits all administrator capabilities plus exclusive governance access (`roles` permissions assignment, provisioning `admin` / `super_admin` accounts, and inspecting immutable `audit_logs`)

---

## Domain Service Layer & Integrity Invariants
- [`app/Services/RentalWorkflowService.php`](app/Services/RentalWorkflowService.php)
  - Wraps critical state changes in `DB::transaction()` with `lockForUpdate()` row locks
  - Prevents double-booking on occupied/reserved bedspaces, enforces one active tenant per bedspace (backed by PostgreSQL partial unique index `bedspaces_active_tenant_unique`), prevents overlapping reservations, activates tenant leases, and restores bedspace availability cleanly upon move-out
- [`app/Services/BillingService.php`](app/Services/BillingService.php)
  - Generates monthly invoices using each contract's agreed rental amount & due day
  - Automatically flags unpaid past-due invoices as `overdue`
  - **Strict Verification Rule:** Tenant-submitted payment proofs remain `pending` (`Payment` + `PaymentEvent` audit history) and NEVER auto-mark an invoice paid until confirmed by owner verification (`verifyPayment`) or authorized manual receipt recording (`recordManualPayment`)
- [`app/Services/AuditLogService.php`](app/Services/AuditLogService.php) & [`app/Services/NotificationService.php`](app/Services/NotificationService.php)
  - Record immutable audit trails and cross-portal notifications across listing moderation, verification, applications, reservations, move-ins/outs, invoices, payments, support tickets, and role/permission changes

---

## Database Schema Highlights
Key normalized tables added across migrations `0001_01_01_000000` through `2026_12_14_000005`:
- **RBAC & Settings:** `users`, `roles`, `permissions`, `permission_role`, `user_roles`, `system_settings`, `audit_logs`
- **Locations & Catalog:** `locations`, `amenities`, `house_amenities`, `house_rules`, `favorites`
- **Listings & Inventory:** `properties` (`boarding_houses`), `property_images`, `rooms`, `bedspaces`, `roommates`
- **Rental Lifecycle:** `inquiries`, `rental_applications`, `reservations`, `tenants`, `rental_contracts`
- **Billing & Upkeep:** `rent_invoices`, `payments`, `payment_events`, `expenses`, `maintenance_requests`
- **Trust, Support & Comms:** `owner_verifications`, `verification_documents`, `conversations`, `messages`, `notifications`, `reviews`, `property_feedback`, `support_tickets`

A full PostgreSQL schema + seed export is included in [`supabase/quickstay_supabase.sql`](supabase/quickstay_supabase.sql). See [`supabase/README.md`](supabase/README.md) for environment setup instructions.

---

## Local Development & Verification

```bash
# Install dependencies & build frontend bundle
composer install
npm install && npm run build

# Migrate & seed database (Oriental & Occidental Mindoro catalog + sample workflow accounts)
php artisan migrate:fresh --seed --force

# Run automated PHPUnit verification suite
php artisan test
```

### Vercel Production Environment Variables
Ensure the following are configured in **Vercel Project Settings** for durable production persistence:
- `DB_CONNECTION=pgsql`
- `SUPABASE_DB_URL` / `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, `DB_SSLMODE=require`
- `APP_KEY`
- `SUPABASE_URL`, `SUPABASE_SERVICE_ROLE_KEY`, `SUPABASE_STORAGE_BUCKET=quickstay-media`
- `MAIL_MAILER`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS="hello@quickstay.ph"`
