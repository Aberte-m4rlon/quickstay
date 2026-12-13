# QuickStay — Supabase PostgreSQL Setup

QuickStay runs on **Supabase PostgreSQL (`pgsql`)** instead of MySQL.

## 1. Environment Variables (Local `.env` or Vercel Project Settings)

Set your Supabase **Session Pooler** connection string (recommended for IPv4 & serverless PHP compatibility on port `5432`):

```env
DB_CONNECTION=pgsql
SUPABASE_DB_URL=postgresql://postgres.<project-ref>:<your-db-password>@aws-0-<region>.pooler.supabase.com:5432/postgres?sslmode=require
DB_URL=${SUPABASE_DB_URL}
DB_SSLMODE=require
```

> **Optional Supabase Storage:** If you also set `SUPABASE_URL` and `SUPABASE_SERVICE_ROLE_KEY` (and create a public bucket named `quickstay-media`), property photos, owner IDs, and avatars upload directly to Supabase Storage.

## 2. Creating Tables & Seed Data in Supabase

You have **two options**:

- **Option A (Laravel Artisan CLI):**
  ```bash
  php artisan migrate --force
  php artisan db:seed --force
  ```
- **Option B (Supabase SQL Editor):**
  Copy the contents of [`supabase/quickstay_supabase.sql`](./quickstay_supabase.sql) and run it directly in **Supabase Dashboard → SQL Editor**.

## 3. Demo Accounts Seeded (Password: `secret`)

| Role | Email | Password |
| :--- | :--- | :--- |
| **Admin** | `admin@example.com` | `secret` |
| **Owner** | `owner@example.com` | `secret` |
| **Renter** | `renter@example.com` | `secret` |
