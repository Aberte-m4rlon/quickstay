<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Owner / Boarding House Billing Settings & Automation Policy
        if (!Schema::hasTable('billing_settings')) {
            Schema::create('billing_settings', function (Blueprint $table) {
                $table->id();
                $table->foreignId('owner_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('property_id')->nullable()->constrained('properties')->cascadeOnDelete();
                $table->unsignedSmallInteger('billing_day')->default(1);
                $table->unsignedSmallInteger('due_day')->default(5);
                $table->unsignedSmallInteger('grace_period_days')->default(3);
                $table->boolean('late_fee_enabled')->default(false);
                $table->string('late_fee_type', 20)->default('fixed'); // fixed, percent
                $table->decimal('late_fee_value', 10, 2)->default(0);
                $table->decimal('default_electricity_fee', 10, 2)->default(0);
                $table->decimal('default_water_fee', 10, 2)->default(0);
                $table->decimal('default_wifi_fee', 10, 2)->default(0);
                $table->boolean('auto_generate_invoices')->default(true);
                $table->boolean('auto_apply_advance')->default(false);
                $table->boolean('send_in_app_reminders')->default(true);
                $table->boolean('send_email_reminders')->default(true);
                $table->unsignedSmallInteger('reminder_days_before')->default(3);
                $table->unsignedSmallInteger('overdue_reminder_frequency_days')->default(3);
                $table->unsignedSmallInteger('reservation_expiry_hours')->default(48);
                $table->string('gcash_number', 50)->nullable();
                $table->string('gcash_name', 120)->nullable();
                $table->string('maya_number', 50)->nullable();
                $table->text('bank_details')->nullable();
                $table->text('payment_instructions')->nullable();
                $table->timestamps();

                $table->unique(['owner_id', 'property_id']);
            });
        }

        // 2. Extend tenants (TenantRecord) for comprehensive boarding management
        if (Schema::hasTable('tenants')) {
            $cols = array_flip(Schema::getColumnListing('tenants'));
            Schema::table('tenants', function (Blueprint $table) use ($cols) {
                if (!isset($cols['tenant_code'])) {
                    $table->string('tenant_code', 40)->nullable()->index();
                }
                if (!isset($cols['monthly_rent'])) {
                    $table->decimal('monthly_rent', 10, 2)->default(0);
                }
                if (!isset($cols['security_deposit'])) {
                    $table->decimal('security_deposit', 10, 2)->default(0);
                }
                if (!isset($cols['advance_payment'])) {
                    $table->decimal('advance_payment', 10, 2)->default(0);
                }
                if (!isset($cols['advance_balance'])) {
                    $table->decimal('advance_balance', 10, 2)->default(0);
                }
                if (!isset($cols['due_day'])) {
                    $table->unsignedSmallInteger('due_day')->default(5);
                }
                if (!isset($cols['move_in_date'])) {
                    $table->date('move_in_date')->nullable();
                }
                if (!isset($cols['move_out_date'])) {
                    $table->date('move_out_date')->nullable();
                }
                if (!isset($cols['emergency_contact_name'])) {
                    $table->string('emergency_contact_name', 150)->nullable();
                }
                if (!isset($cols['emergency_contact_phone'])) {
                    $table->string('emergency_contact_phone', 60)->nullable();
                }
                if (!isset($cols['billing_notes'])) {
                    $table->text('billing_notes')->nullable();
                }
            });
        }

        // 3. Extend rental_contracts
        if (Schema::hasTable('rental_contracts')) {
            $cols = array_flip(Schema::getColumnListing('rental_contracts'));
            Schema::table('rental_contracts', function (Blueprint $table) use ($cols) {
                if (!isset($cols['billing_frequency'])) {
                    $table->string('billing_frequency', 30)->default('monthly');
                }
                if (!isset($cols['late_fee_permitted'])) {
                    $table->boolean('late_fee_permitted')->default(false);
                }
                if (!isset($cols['late_fee_amount'])) {
                    $table->decimal('late_fee_amount', 10, 2)->default(0);
                }
                if (!isset($cols['additional_agreements'])) {
                    $table->text('additional_agreements')->nullable();
                }
                if (!isset($cols['house_rules_snapshot'])) {
                    $table->text('house_rules_snapshot')->nullable();
                }
                if (!isset($cols['renewal_count'])) {
                    $table->unsignedInteger('renewal_count')->default(0);
                }
                if (!isset($cols['parent_contract_id'])) {
                    $table->unsignedBigInteger('parent_contract_id')->nullable()->index();
                }
                if (!isset($cols['signed_at'])) {
                    $table->timestamp('signed_at')->nullable();
                }
                if (!isset($cols['terminated_at'])) {
                    $table->timestamp('terminated_at')->nullable();
                }
                if (!isset($cols['termination_reason'])) {
                    $table->text('termination_reason')->nullable();
                }
                if (!isset($cols['amended_at'])) {
                    $table->timestamp('amended_at')->nullable();
                }
                if (!isset($cols['move_out_settlement_notes'])) {
                    $table->text('move_out_settlement_notes')->nullable();
                }
            });
        }

        // 4. Extend rent_invoices for itemized billing, carry-forward balance & remaining tracking
        if (Schema::hasTable('rent_invoices')) {
            $cols = array_flip(Schema::getColumnListing('rent_invoices'));
            Schema::table('rent_invoices', function (Blueprint $table) use ($cols) {
                if (!isset($cols['tenant_record_id'])) {
                    $table->unsignedBigInteger('tenant_record_id')->nullable()->index();
                }
                if (!isset($cols['billing_period_start'])) {
                    $table->date('billing_period_start')->nullable();
                }
                if (!isset($cols['billing_period_end'])) {
                    $table->date('billing_period_end')->nullable();
                }
                if (!isset($cols['previous_balance'])) {
                    $table->decimal('previous_balance', 10, 2)->default(0);
                }
                if (!isset($cols['electricity_charge'])) {
                    $table->decimal('electricity_charge', 10, 2)->default(0);
                }
                if (!isset($cols['water_charge'])) {
                    $table->decimal('water_charge', 10, 2)->default(0);
                }
                if (!isset($cols['wifi_charge'])) {
                    $table->decimal('wifi_charge', 10, 2)->default(0);
                }
                if (!isset($cols['maintenance_charge'])) {
                    $table->decimal('maintenance_charge', 10, 2)->default(0);
                }
                if (!isset($cols['discount_amount'])) {
                    $table->decimal('discount_amount', 10, 2)->default(0);
                }
                if (!isset($cols['advance_applied'])) {
                    $table->decimal('advance_applied', 10, 2)->default(0);
                }
                if (!isset($cols['subtotal'])) {
                    $table->decimal('subtotal', 10, 2)->default(0);
                }
                if (!isset($cols['remaining_balance'])) {
                    $table->decimal('remaining_balance', 10, 2)->default(0);
                }
                if (!isset($cols['is_auto_generated'])) {
                    $table->boolean('is_auto_generated')->default(false);
                }
                if (!isset($cols['issued_at'])) {
                    $table->timestamp('issued_at')->nullable();
                }
                if (!isset($cols['overdue_notified_at'])) {
                    $table->timestamp('overdue_notified_at')->nullable();
                }
                if (!isset($cols['reminder_sent_at'])) {
                    $table->timestamp('reminder_sent_at')->nullable();
                }
                if (!isset($cols['cancelled_at'])) {
                    $table->timestamp('cancelled_at')->nullable();
                }
                if (!isset($cols['carried_into_invoice_id'])) {
                    $table->unsignedBigInteger('carried_into_invoice_id')->nullable()->index();
                }
            });

            // Backfill remaining_balance and subtotal cleanly for any existing invoices (SQLite & Postgres portable)
            DB::statement('UPDATE rent_invoices SET subtotal = COALESCE(rent_amount, 0) + COALESCE(utilities_amount, 0) + COALESCE(other_charges, 0) + COALESCE(late_fee, 0) WHERE subtotal = 0 AND COALESCE(total_amount, 0) > 0');
            DB::statement('UPDATE rent_invoices SET remaining_balance = CASE WHEN COALESCE(total_amount, 0) > COALESCE(paid_amount, 0) THEN COALESCE(total_amount, 0) - COALESCE(paid_amount, 0) ELSE 0 END WHERE remaining_balance = 0 AND COALESCE(total_amount, 0) > COALESCE(paid_amount, 0)');

            // Prevent duplicate monthly auto-generated invoices for the same contract period (allows ad-hoc/move-out custom invoices in same month)
            try {
                if (DB::getDriverName() === 'pgsql') {
                    DB::statement('DROP INDEX IF EXISTS rent_invoices_contract_period_unique');
                    DB::statement("CREATE UNIQUE INDEX IF NOT EXISTS rent_invoices_contract_period_unique ON rent_invoices (contract_id, billing_month, billing_year) WHERE contract_id IS NOT NULL AND billing_month IS NOT NULL AND billing_year IS NOT NULL AND is_auto_generated IS TRUE AND status <> 'cancelled'");
                } else {
                    DB::statement('DROP INDEX IF EXISTS rent_invoices_contract_period_unique');
                    DB::statement("CREATE UNIQUE INDEX IF NOT EXISTS rent_invoices_contract_period_unique ON rent_invoices (contract_id, billing_month, billing_year) WHERE contract_id IS NOT NULL AND billing_month IS NOT NULL AND billing_year IS NOT NULL AND is_auto_generated = 1 AND status <> 'cancelled'");
                }
            } catch (\Throwable) {
                try {
                    DB::statement('CREATE INDEX rent_invoices_contract_period_idx ON rent_invoices (contract_id, billing_month, billing_year)');
                } catch (\Throwable) {
                }
            }
        }

        // 5. Itemized Invoice Line Items
        if (!Schema::hasTable('invoice_items')) {
            Schema::create('invoice_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('invoice_id')->constrained('rent_invoices')->cascadeOnDelete();
                $table->string('category', 40)->default('rent'); // rent, previous_balance, electricity, water, wifi, maintenance, other, late_fee, discount, advance_credit
                $table->string('description');
                $table->decimal('quantity', 8, 2)->default(1);
                $table->decimal('unit_price', 10, 2)->default(0);
                $table->decimal('amount', 10, 2)->default(0);
                $table->boolean('is_recurring')->default(false);
                $table->timestamps();

                $table->index(['invoice_id', 'category']);
            });
        }

        // 6. Extend payments for idempotency & auditability
        if (Schema::hasTable('payments')) {
            $cols = array_flip(Schema::getColumnListing('payments'));
            Schema::table('payments', function (Blueprint $table) use ($cols) {
                if (!isset($cols['tenant_record_id'])) {
                    $table->unsignedBigInteger('tenant_record_id')->nullable()->index();
                }
                if (!isset($cols['idempotency_key'])) {
                    $table->string('idempotency_key', 120)->nullable()->unique();
                }
                if (!isset($cols['allocated_amount'])) {
                    $table->decimal('allocated_amount', 10, 2)->default(0);
                }
                if (!isset($cols['rejected_reason'])) {
                    $table->text('rejected_reason')->nullable();
                }
                if (!isset($cols['refunded_at'])) {
                    $table->timestamp('refunded_at')->nullable();
                }
                if (!isset($cols['recorded_by'])) {
                    $table->unsignedBigInteger('recorded_by')->nullable()->index();
                }
            });
        }

        // 7. Payment Allocations Ledger
        if (!Schema::hasTable('payment_allocations')) {
            Schema::create('payment_allocations', function (Blueprint $table) {
                $table->id();
                $table->foreignId('payment_id')->constrained('payments')->cascadeOnDelete();
                $table->foreignId('invoice_id')->constrained('rent_invoices')->cascadeOnDelete();
                $table->decimal('allocated_amount', 10, 2);
                $table->string('notes')->nullable();
                $table->timestamps();

                $table->unique(['payment_id', 'invoice_id']);
            });
        }

        // 8. Payment Adjustments / Reversals / Credit Memos (never silently delete confirmed payments)
        if (!Schema::hasTable('payment_adjustments')) {
            Schema::create('payment_adjustments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('payment_id')->nullable()->constrained('payments')->nullOnDelete();
                $table->foreignId('invoice_id')->constrained('rent_invoices')->cascadeOnDelete();
                $table->foreignId('property_id')->constrained('properties')->cascadeOnDelete();
                $table->foreignId('tenant_user_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('owner_id')->constrained('users')->cascadeOnDelete();
                $table->string('adjustment_type', 40); // reversal, refund, credit_memo, discount, write_off, late_fee_waiver, correction
                $table->decimal('amount', 10, 2);
                $table->text('reason');
                $table->foreignId('adjusted_by')->constrained('users');
                $table->timestamps();

                $table->index(['invoice_id', 'adjustment_type']);
            });
        }

        // 9. Security Deposit & Advance Rent Ledger
        if (!Schema::hasTable('deposit_ledgers')) {
            Schema::create('deposit_ledgers', function (Blueprint $table) {
                $table->id();
                $table->foreignId('contract_id')->nullable()->constrained('rental_contracts')->nullOnDelete();
                $table->unsignedBigInteger('tenant_record_id')->nullable()->index();
                $table->foreignId('tenant_user_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('owner_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('property_id')->constrained('properties')->cascadeOnDelete();
                $table->string('entry_type', 40); // security_deposit_held, advance_received, advance_applied, move_out_deduction, deposit_refunded
                $table->decimal('amount', 10, 2);
                $table->string('description');
                $table->unsignedBigInteger('reference_invoice_id')->nullable();
                $table->unsignedBigInteger('recorded_by')->nullable();
                $table->timestamps();

                $table->index(['contract_id', 'entry_type']);
                $table->index(['tenant_user_id', 'entry_type']);
            });
        }

        // 10. Extend expenses for payment method, numbering & maintenance linkage
        if (Schema::hasTable('expenses')) {
            $cols = array_flip(Schema::getColumnListing('expenses'));
            Schema::table('expenses', function (Blueprint $table) use ($cols) {
                if (!isset($cols['expense_number'])) {
                    $table->string('expense_number', 50)->nullable()->index();
                }
                if (!isset($cols['payment_method'])) {
                    $table->string('payment_method', 40)->default('cash');
                }
                if (!isset($cols['maintenance_request_id'])) {
                    $table->unsignedBigInteger('maintenance_request_id')->nullable()->index();
                }
                if (!isset($cols['vendor_name'])) {
                    $table->string('vendor_name', 150)->nullable();
                }
                if (!isset($cols['notes'])) {
                    $table->text('notes')->nullable();
                }
            });
        }

        // 11. Extend maintenance_requests for categories, photos & status lifecycle
        if (Schema::hasTable('maintenance_requests')) {
            $cols = array_flip(Schema::getColumnListing('maintenance_requests'));
            Schema::table('maintenance_requests', function (Blueprint $table) use ($cols) {
                if (!isset($cols['category'])) {
                    $table->string('category', 50)->default('general');
                }
                if (!isset($cols['photo_url'])) {
                    $table->text('photo_url')->nullable();
                }
                if (!isset($cols['approved_at'])) {
                    $table->timestamp('approved_at')->nullable();
                }
                if (!isset($cols['started_at'])) {
                    $table->timestamp('started_at')->nullable();
                }
                if (!isset($cols['expense_id'])) {
                    $table->unsignedBigInteger('expense_id')->nullable()->index();
                }
            });
        }

        // 12. Scheduled Automation Execution Logs
        if (!Schema::hasTable('automation_job_logs')) {
            Schema::create('automation_job_logs', function (Blueprint $table) {
                $table->id();
                $table->string('job_name', 80)->index();
                $table->string('run_key', 120)->nullable()->index();
                $table->string('status', 30)->default('completed');
                $table->unsignedInteger('processed_count')->default(0);
                $table->json('details')->nullable();
                $table->text('error_message')->nullable();
                $table->timestamp('started_at')->nullable();
                $table->timestamp('finished_at')->nullable();
                $table->timestamps();
            });
        }

        // 13. Safe idempotent backfill for pre-existing live database records
        if (Schema::hasTable('tenants') && Schema::hasTable('rental_contracts')) {
            foreach (DB::table('rental_contracts')->get() as $ctr) {
                if ($ctr->tenant_record_id) {
                    DB::table('tenants')->where('id', $ctr->tenant_record_id)->whereNull('tenant_code')->update([
                        'tenant_code' => 'TNT-' . date('Y') . '-' . str_pad((string) $ctr->tenant_record_id, 4, '0', STR_PAD_LEFT),
                        'monthly_rent' => $ctr->monthly_rent,
                        'security_deposit' => $ctr->security_deposit,
                        'advance_payment' => $ctr->advance_payment,
                        'advance_balance' => $ctr->advance_payment,
                        'due_day' => $ctr->due_day ?? 5,
                    ]);
                }
                if ((float) $ctr->security_deposit > 0 && !DB::table('deposit_ledgers')->where('contract_id', $ctr->id)->exists()) {
                    DB::table('deposit_ledgers')->insert([
                        'contract_id' => $ctr->id,
                        'tenant_record_id' => $ctr->tenant_record_id,
                        'tenant_user_id' => $ctr->tenant_user_id,
                        'owner_id' => $ctr->owner_id,
                        'property_id' => $ctr->property_id,
                        'entry_type' => 'security_deposit_held',
                        'amount' => $ctr->security_deposit,
                        'description' => 'Backfilled security deposit from contract ' . $ctr->contract_number,
                        'recorded_by' => $ctr->owner_id,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }

        if (Schema::hasTable('payments') && Schema::hasTable('payment_allocations')) {
            foreach (DB::table('payments')->where('status', 'verified')->whereNotNull('invoice_id')->get() as $p) {
                $existsAlloc = DB::table('payment_allocations')
                    ->where('payment_id', $p->id)
                    ->where('invoice_id', $p->invoice_id)
                    ->exists();
                if (!$existsAlloc) {
                    DB::table('payment_allocations')->insert([
                        'payment_id' => $p->id,
                        'invoice_id' => $p->invoice_id,
                        'allocated_amount' => $p->amount,
                        'notes' => 'Backfilled verified payment allocation',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }

        if (Schema::hasTable('rent_invoices') && Schema::hasTable('invoice_items')) {
            foreach (DB::table('rent_invoices')->get() as $inv) {
                if (!DB::table('invoice_items')->where('invoice_id', $inv->id)->exists()) {
                    DB::table('invoice_items')->insert([
                        'invoice_id' => $inv->id,
                        'category' => 'rent',
                        'description' => 'Monthly Room / Bedspace Rent (' . $inv->billing_period . ')',
                        'quantity' => 1,
                        'unit_price' => $inv->rent_amount,
                        'amount' => $inv->rent_amount,
                        'is_recurring' => true,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                    if ((float) $inv->utilities_amount > 0) {
                        DB::table('invoice_items')->insert([
                            'invoice_id' => $inv->id,
                            'category' => 'electricity',
                            'description' => 'Utilities / Electric Charge',
                            'quantity' => 1,
                            'unit_price' => $inv->utilities_amount,
                            'amount' => $inv->utilities_amount,
                            'is_recurring' => false,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('automation_job_logs');
        Schema::dropIfExists('deposit_ledgers');
        Schema::dropIfExists('payment_adjustments');
        Schema::dropIfExists('payment_allocations');
        Schema::dropIfExists('invoice_items');
        Schema::dropIfExists('billing_settings');
    }
};
