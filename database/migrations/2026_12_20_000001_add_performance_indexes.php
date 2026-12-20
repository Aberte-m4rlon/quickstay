<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $driver = DB::connection()->getDriverName();
        if (!in_array($driver, ['pgsql', 'sqlite'], true)) {
            return;
        }

        $indexes = [
            'CREATE INDEX IF NOT EXISTS idx_properties_verified_pub_feat ON properties (is_verified, publication_status, is_featured)',
            'CREATE INDEX IF NOT EXISTS idx_properties_owner_status ON properties (owner_id, status)',
            'CREATE INDEX IF NOT EXISTS idx_property_feedback_prop ON property_feedback (property_id)',
            'CREATE INDEX IF NOT EXISTS idx_messages_receiver_read ON messages (receiver_id, is_read)',
            'CREATE INDEX IF NOT EXISTS idx_rental_apps_prop_status ON rental_applications (property_id, status)',
            'CREATE INDEX IF NOT EXISTS idx_rental_apps_tenant_status ON rental_applications (tenant_id, status)',
            'CREATE INDEX IF NOT EXISTS idx_payments_owner_status ON payments (owner_id, status)',
            'CREATE INDEX IF NOT EXISTS idx_payments_tenant_created ON payments (tenant_user_id, created_at)',
            'CREATE INDEX IF NOT EXISTS idx_bedspaces_status_tenant ON bedspaces (status, active_tenant_id)',
            'CREATE INDEX IF NOT EXISTS idx_bedspaces_prop_status ON bedspaces (property_id, status)',
            'CREATE INDEX IF NOT EXISTS idx_rent_invoices_tenant_status_due ON rent_invoices (tenant_user_id, status, due_date)',
            'CREATE INDEX IF NOT EXISTS idx_rent_invoices_owner_period ON rent_invoices (owner_id, billing_year, billing_month)',
        ];

        foreach ($indexes as $sql) {
            try {
                DB::statement($sql);
            } catch (\Throwable) {
                // Keep migration resilient across incremental schemas
            }
        }
    }

    public function down(): void
    {
        $driver = DB::connection()->getDriverName();
        if (!in_array($driver, ['pgsql', 'sqlite'], true)) {
            return;
        }

        foreach ([
            'idx_properties_verified_pub_feat',
            'idx_properties_owner_status',
            'idx_property_feedback_prop',
            'idx_messages_receiver_read',
            'idx_rental_apps_prop_status',
            'idx_rental_apps_tenant_status',
            'idx_payments_owner_status',
            'idx_payments_tenant_created',
            'idx_bedspaces_status_tenant',
            'idx_bedspaces_prop_status',
            'idx_rent_invoices_tenant_status_due',
            'idx_rent_invoices_owner_period',
        ] as $name) {
            try {
                DB::statement('DROP INDEX IF EXISTS ' . $name);
            } catch (\Throwable) {
            }
        }
    }
};
