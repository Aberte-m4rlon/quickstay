# QuickStay — Supabase PostgreSQL & Production Setup

QuickStay runs on **Supabase PostgreSQL (`pgsql`)**, **Supabase Storage**, and Laravel session/auth flows across Oriental & Occidental Mindoro.

## 1. Environment Variables (Local `.env` or Vercel Project Settings)

Set your Supabase **Session Pooler** connection settings (recommended for IPv4 & serverless PHP compatibility on port `5432`):

```env
DB_CONNECTION=pgsql
SUPABASE_DB_URL=postgresql://postgres.<project-ref>:<your-db-password>@aws-0-<region>.pooler.supabase.com:5432/postgres?sslmode=require
DB_URL=${SUPABASE_DB_URL}
DB_SSLMODE=require
```

Or if using separate DB fields on Vercel (`DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`), ensure **`DB_PASSWORD`** is also configured so the app persists to Supabase instead of falling back to ephemeral serverless storage.

### Optional Production Services
- **Supabase Storage (`quickstay-media` bucket):** Set `SUPABASE_URL` and `SUPABASE_SERVICE_ROLE_KEY` so uploaded boarding house photos, room galleries, owner ID verification documents, payment proofs, and avatars are stored durably in Supabase Storage.
- **Password Reset & Verification Emails:** Configure `MAIL_MAILER=smtp` (or `resend` with `RESEND_KEY`) plus `MAIL_FROM_ADDRESS="hello@quickstay.ph"` so forgot-password and verification emails send cleanly.
- **Session Security Key:** Set a dedicated `APP_KEY` in Vercel Project Settings (`php artisan key:generate --show`).

## 2. Creating Normalized Boarding House Tables & Seed Data in Supabase

You have **two options**:

- **Option A (Laravel Artisan CLI):**
  ```bash
  php artisan migrate --force
  php artisan db:seed --force
  ```
- **Option B (Supabase SQL Editor):**
  Import or paste [`supabase/quickstay_supabase.sql`](./quickstay_supabase.sql) directly in **Supabase Dashboard → SQL Editor** (includes `users`, `roles`, `permissions`, `locations`, `amenities`, `properties`, `rooms`, `bedspaces`, `rental_applications`, `reservations`, `tenants`, `rental_contracts`, `rent_invoices`, `payments`, `payment_events`, `expenses`, `maintenance_requests`, `owner_verifications`, `verification_documents`, `conversations`, `messages`, `notifications`, `reviews`, `support_tickets`, `audit_logs`, and `system_settings`).
