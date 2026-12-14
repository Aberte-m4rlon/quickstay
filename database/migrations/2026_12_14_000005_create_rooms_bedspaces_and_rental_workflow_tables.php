<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private function columnExists(string $table, string $column): bool
    {
        if (DB::connection()->getDriverName() === 'sqlite') {
            $safeTable = str_replace('"', '', $table);
            foreach (DB::select("PRAGMA table_info(\"{$safeTable}\")") as $col) {
                if (($col->name ?? null) === $column) {
                    return true;
                }
            }
            return false;
        }

        return Schema::hasColumn($table, $column);
    }

    public function up(): void
    {
        $driver = DB::connection()->getDriverName();

        if (!Schema::hasTable('rooms')) {
            Schema::create('rooms', function (Blueprint $table) {
                $table->id();
                $table->foreignId('property_id')->constrained('properties')->onDelete('cascade');
                $table->string('room_number');
                $table->string('room_type')->default('shared_room'); // private_room, shared_room, dormitory, bedspace_room
                $table->unsignedInteger('capacity')->default(1);
                $table->decimal('monthly_rate', 10, 2);
                $table->decimal('deposit_amount', 10, 2)->default(0);
                $table->decimal('advance_amount', 10, 2)->default(0);
                $table->string('status')->default('available')->index(); // available, occupied, reserved, maintenance
                $table->string('floor_label')->nullable();
                $table->text('description')->nullable();
                $table->timestamps();
                $table->unique(['property_id', 'room_number']);
            });
        }

        if (!Schema::hasTable('bedspaces')) {
            Schema::create('bedspaces', function (Blueprint $table) {
                $table->id();
                $table->foreignId('room_id')->constrained('rooms')->onDelete('cascade');
                $table->foreignId('property_id')->constrained('properties')->onDelete('cascade');
                $table->string('bed_code');
                $table->decimal('monthly_rate', 10, 2);
                $table->string('status')->default('available')->index(); // available, reserved, occupied, maintenance
                $table->foreignId('active_tenant_id')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('occupied_at')->nullable();
                $table->string('notes')->nullable();
                $table->timestamps();
                $table->unique(['room_id', 'bed_code']);
            });

            if ($driver === 'pgsql') {
                DB::statement('CREATE UNIQUE INDEX bedspaces_active_tenant_unique ON bedspaces (active_tenant_id) WHERE active_tenant_id IS NOT NULL');
            } elseif ($driver === 'sqlite') {
                try {
                    DB::statement('CREATE UNIQUE INDEX bedspaces_active_tenant_unique ON bedspaces (active_tenant_id) WHERE active_tenant_id IS NOT NULL');
                } catch (\Throwable $e) {
                    // Older SQLite runtimes (< 3.8.0) do not support partial WHERE indexes; RentalWorkflowService enforces single active bedspace per tenant.
                }
            }
        }

        if (!Schema::hasTable('rental_applications')) {
            Schema::create('rental_applications', function (Blueprint $table) {
                $table->id();
                $table->string('application_number')->unique();
                $table->foreignId('property_id')->constrained('properties')->onDelete('cascade');
                $table->foreignId('room_id')->nullable()->constrained('rooms')->nullOnDelete();
                $table->foreignId('bedspace_id')->nullable()->constrained('bedspaces')->nullOnDelete();
                $table->foreignId('tenant_id')->constrained('users')->onDelete('cascade');
                $table->foreignId('inquiry_id')->nullable()->constrained('inquiries')->nullOnDelete();
                $table->date('requested_move_in')->nullable();
                $table->unsignedInteger('duration_months')->default(6);
                $table->unsignedInteger('occupants_count')->default(1);
                $table->string('applicant_phone')->nullable();
                $table->string('emergency_contact')->nullable();
                $table->string('occupation_or_school')->nullable();
                $table->text('message')->nullable();
                $table->string('status')->default('pending')->index(); // pending, approved, rejected, withdrawn, converted
                $table->text('decision_reason')->nullable();
                $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('reviewed_at')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('reservations')) {
            Schema::create('reservations', function (Blueprint $table) {
                $table->id();
                $table->string('reservation_code')->unique();
                $table->foreignId('property_id')->constrained('properties')->onDelete('cascade');
                $table->foreignId('room_id')->constrained('rooms')->onDelete('cascade');
                $table->foreignId('bedspace_id')->nullable()->constrained('bedspaces')->nullOnDelete();
                $table->foreignId('tenant_id')->constrained('users')->onDelete('cascade');
                $table->foreignId('application_id')->nullable()->constrained('rental_applications')->nullOnDelete();
                $table->date('reserved_from');
                $table->date('reserved_until')->nullable();
                $table->timestamp('expires_at')->nullable();
                $table->decimal('reservation_fee', 10, 2)->default(0);
                $table->string('payment_status')->default('unpaid'); // unpaid, pending, paid, refunded
                $table->string('status')->default('pending_payment')->index(); // pending_payment, confirmed, cancelled, expired, converted
                $table->text('cancellation_reason')->nullable();
                $table->timestamp('confirmed_at')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('tenants')) {
            Schema::create('tenants', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
                $table->foreignId('property_id')->constrained('properties')->onDelete('cascade');
                $table->foreignId('owner_id')->constrained('users')->onDelete('cascade');
                $table->foreignId('room_id')->nullable()->constrained('rooms')->nullOnDelete();
                $table->foreignId('bedspace_id')->nullable()->constrained('bedspaces')->nullOnDelete();
                $table->string('status')->default('active')->index(); // active, notice_given, moved_out
                $table->date('move_in_date');
                $table->date('expected_move_out_date')->nullable();
                $table->date('actual_move_out_date')->nullable();
                $table->string('emergency_contact')->nullable();
                $table->string('school_or_workplace')->nullable();
                $table->text('notes')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('rental_contracts')) {
            Schema::create('rental_contracts', function (Blueprint $table) {
                $table->id();
                $table->string('contract_number')->unique();
                $table->foreignId('property_id')->constrained('properties')->onDelete('cascade');
                $table->foreignId('room_id')->constrained('rooms')->onDelete('cascade');
                $table->foreignId('bedspace_id')->nullable()->constrained('bedspaces')->nullOnDelete();
                $table->foreignId('tenant_user_id')->constrained('users')->onDelete('cascade');
                $table->foreignId('owner_id')->constrained('users')->onDelete('cascade');
                $table->foreignId('tenant_record_id')->nullable()->constrained('tenants')->nullOnDelete();
                $table->foreignId('application_id')->nullable()->constrained('rental_applications')->nullOnDelete();
                $table->date('start_date');
                $table->date('end_date');
                $table->decimal('monthly_rent', 10, 2);
                $table->decimal('security_deposit', 10, 2)->default(0);
                $table->decimal('advance_payment', 10, 2)->default(0);
                $table->unsignedSmallInteger('due_day')->default(5);
                $table->text('utilities_terms')->nullable();
                $table->text('house_rules_snapshot')->nullable();
                $table->string('status')->default('active')->index(); // active, pending_renewal, ended, terminated
                $table->timestamp('renewal_requested_at')->nullable();
                $table->timestamp('move_out_notice_at')->nullable();
                $table->text('move_out_reason')->nullable();
                $table->timestamp('ended_at')->nullable();
                $table->timestamp('signed_at')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('rent_invoices')) {
            Schema::create('rent_invoices', function (Blueprint $table) {
                $table->id();
                $table->string('invoice_number')->unique();
                $table->foreignId('contract_id')->nullable()->constrained('rental_contracts')->nullOnDelete();
                $table->foreignId('property_id')->constrained('properties')->onDelete('cascade');
                $table->foreignId('room_id')->nullable()->constrained('rooms')->nullOnDelete();
                $table->foreignId('bedspace_id')->nullable()->constrained('bedspaces')->nullOnDelete();
                $table->foreignId('tenant_user_id')->constrained('users')->onDelete('cascade');
                $table->foreignId('owner_id')->constrained('users')->onDelete('cascade');
                $table->string('billing_period');
                $table->unsignedSmallInteger('billing_month');
                $table->unsignedSmallInteger('billing_year');
                $table->date('due_date');
                $table->decimal('rent_amount', 10, 2);
                $table->decimal('utilities_amount', 10, 2)->default(0);
                $table->decimal('other_charges', 10, 2)->default(0);
                $table->decimal('credits_amount', 10, 2)->default(0);
                $table->decimal('late_fee', 10, 2)->default(0);
                $table->decimal('total_amount', 10, 2);
                $table->decimal('paid_amount', 10, 2)->default(0);
                $table->string('status')->default('unpaid')->index(); // unpaid, pending, paid, overdue, failed, refunded
                $table->text('notes')->nullable();
                $table->timestamp('reminded_at')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('payments')) {
            Schema::create('payments', function (Blueprint $table) {
                $table->id();
                $table->string('receipt_number')->unique();
                $table->foreignId('invoice_id')->nullable()->constrained('rent_invoices')->nullOnDelete();
                $table->foreignId('contract_id')->nullable()->constrained('rental_contracts')->nullOnDelete();
                $table->foreignId('reservation_id')->nullable()->constrained('reservations')->nullOnDelete();
                $table->foreignId('tenant_user_id')->constrained('users')->onDelete('cascade');
                $table->foreignId('owner_id')->constrained('users')->onDelete('cascade');
                $table->foreignId('property_id')->constrained('properties')->onDelete('cascade');
                $table->decimal('amount', 10, 2);
                $table->string('method')->default('cash'); // cash, gcash, maya, bank_transfer, card
                $table->string('payment_type')->default('monthly_rent'); // monthly_rent, deposit, advance, reservation, utilities
                $table->string('reference_number')->nullable();
                $table->string('status')->default('pending')->index(); // pending, verified, rejected, refunded
                $table->boolean('is_manual')->default(false);
                $table->timestamp('paid_at')->nullable();
                $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('verified_at')->nullable();
                $table->text('notes')->nullable();
                $table->text('proof_url')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('payment_events')) {
            Schema::create('payment_events', function (Blueprint $table) {
                $table->id();
                $table->foreignId('payment_id')->constrained('payments')->onDelete('cascade');
                $table->string('event_type');
                $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
                $table->json('payload')->nullable();
                $table->text('notes')->nullable();
                $table->timestamp('created_at')->useCurrent();
            });
        }

        if (!Schema::hasTable('expenses')) {
            Schema::create('expenses', function (Blueprint $table) {
                $table->id();
                $table->foreignId('property_id')->constrained('properties')->onDelete('cascade');
                $table->foreignId('owner_id')->constrained('users')->onDelete('cascade');
                $table->string('category')->default('utilities'); // utilities, repairs, cleaning, internet, supplies, tax, other
                $table->string('title');
                $table->decimal('amount', 10, 2);
                $table->date('expense_date');
                $table->text('description')->nullable();
                $table->text('receipt_url')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('maintenance_requests')) {
            Schema::create('maintenance_requests', function (Blueprint $table) {
                $table->id();
                $table->foreignId('property_id')->constrained('properties')->onDelete('cascade');
                $table->foreignId('room_id')->nullable()->constrained('rooms')->nullOnDelete();
                $table->foreignId('bedspace_id')->nullable()->constrained('bedspaces')->nullOnDelete();
                $table->foreignId('tenant_user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('owner_id')->constrained('users')->onDelete('cascade');
                $table->string('title');
                $table->text('description');
                $table->string('priority')->default('medium'); // low, medium, high, urgent
                $table->string('status')->default('open')->index(); // open, in_progress, resolved, closed
                $table->decimal('cost', 10, 2)->default(0);
                $table->text('resolution_notes')->nullable();
                $table->timestamp('resolved_at')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('conversations')) {
            Schema::create('conversations', function (Blueprint $table) {
                $table->id();
                $table->foreignId('property_id')->nullable()->constrained('properties')->nullOnDelete();
                $table->foreignId('tenant_id')->constrained('users')->onDelete('cascade');
                $table->foreignId('owner_id')->constrained('users')->onDelete('cascade');
                $table->timestamp('last_message_at')->nullable();
                $table->timestamps();
                $table->unique(['property_id', 'tenant_id', 'owner_id']);
            });
        }

        $hasConvId = $this->columnExists('messages', 'conversation_id');
        if (!$hasConvId) {
            Schema::table('messages', function (Blueprint $table) use ($driver) {
                if ($driver === 'sqlite') {
                    $table->unsignedBigInteger('conversation_id')->nullable();
                } else {
                    $table->foreignId('conversation_id')->nullable()->constrained('conversations')->nullOnDelete();
                }
            });
        }

        if (!Schema::hasTable('notifications')) {
            Schema::create('notifications', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
                $table->string('type')->default('system'); // application, reservation, invoice, payment, message, verification, support, system
                $table->string('title');
                $table->text('body');
                $table->string('action_url')->nullable();
                $table->json('data')->nullable();
                $table->boolean('is_read')->default(false)->index();
                $table->timestamp('read_at')->nullable();
                $table->timestamps();
                $table->index(['user_id', 'is_read']);
            });
        }

        $reviewCols = [
            'status' => $this->columnExists('reviews', 'status'),
            'moderation_notes' => $this->columnExists('reviews', 'moderation_notes'),
            'moderated_by' => $this->columnExists('reviews', 'moderated_by'),
            'contract_id' => $this->columnExists('reviews', 'contract_id'),
        ];

        if (in_array(false, $reviewCols, true)) {
            Schema::table('reviews', function (Blueprint $table) use ($driver, $reviewCols) {
                if (!$reviewCols['status']) {
                    $table->string('status')->default('published')->index();
                }
                if (!$reviewCols['moderation_notes']) {
                    $table->text('moderation_notes')->nullable();
                }
                if (!$reviewCols['moderated_by']) {
                    if ($driver === 'sqlite') {
                        $table->unsignedBigInteger('moderated_by')->nullable();
                    } else {
                        $table->foreignId('moderated_by')->nullable()->constrained('users')->nullOnDelete();
                    }
                }
                if (!$reviewCols['contract_id']) {
                    if ($driver === 'sqlite') {
                        $table->unsignedBigInteger('contract_id')->nullable();
                    } else {
                        $table->foreignId('contract_id')->nullable()->constrained('rental_contracts')->nullOnDelete();
                    }
                }
            });
        }

        if (!Schema::hasTable('owner_verifications')) {
            Schema::create('owner_verifications', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
                $table->string('business_name')->nullable();
                $table->string('business_address')->nullable();
                $table->string('government_id_type')->nullable();
                $table->string('government_id_number')->nullable();
                $table->string('status')->default('pending')->index(); // pending, under_review, approved, rejected
                $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('reviewed_at')->nullable();
                $table->text('rejection_reason')->nullable();
                $table->text('notes')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('verification_documents')) {
            Schema::create('verification_documents', function (Blueprint $table) {
                $table->id();
                $table->foreignId('owner_verification_id')->constrained('owner_verifications')->onDelete('cascade');
                $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
                $table->string('document_type')->default('government_id'); // government_id, business_permit, barangay_clearance, property_proof
                $table->text('file_path');
                $table->string('original_name')->nullable();
                $table->string('status')->default('pending');
                $table->text('notes')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('support_tickets')) {
            Schema::create('support_tickets', function (Blueprint $table) {
                $table->id();
                $table->string('ticket_number')->unique();
                $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
                $table->foreignId('property_id')->nullable()->constrained('properties')->nullOnDelete();
                $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
                $table->string('category')->default('general'); // general, listing_report, complaint, payment_issue, safety, account
                $table->string('subject');
                $table->text('description');
                $table->string('priority')->default('medium'); // low, medium, high, urgent
                $table->string('status')->default('open')->index(); // open, investigating, resolved, closed
                $table->text('resolution_notes')->nullable();
                $table->timestamp('resolved_at')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('audit_logs')) {
            Schema::create('audit_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('actor_role')->nullable();
                $table->string('action')->index();
                $table->string('entity_type')->index();
                $table->unsignedBigInteger('entity_id')->nullable()->index();
                $table->string('ip_address', 45)->nullable();
                $table->json('metadata')->nullable();
                $table->timestamp('created_at')->useCurrent();
            });
        }

        if (!Schema::hasTable('system_settings')) {
            Schema::create('system_settings', function (Blueprint $table) {
                $table->id();
                $table->string('key')->unique();
                $table->text('value')->nullable();
                $table->string('group')->default('general');
                $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        $tables = [
            'system_settings',
            'audit_logs',
            'support_tickets',
            'verification_documents',
            'owner_verifications',
            'notifications',
            'conversations',
            'maintenance_requests',
            'expenses',
            'payment_events',
            'payments',
            'rent_invoices',
            'rental_contracts',
            'tenants',
            'reservations',
            'rental_applications',
            'bedspaces',
            'rooms',
        ];

        foreach ($tables as $t) {
            Schema::dropIfExists($t);
        }
    }
};
