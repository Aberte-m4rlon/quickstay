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

        $userCols = [
            'account_status' => $this->columnExists('users', 'account_status'),
            'suspended_at' => $this->columnExists('users', 'suspended_at'),
            'suspended_reason' => $this->columnExists('users', 'suspended_reason'),
            'emergency_contact' => $this->columnExists('users', 'emergency_contact'),
            'school_or_workplace' => $this->columnExists('users', 'school_or_workplace'),
        ];

        if (in_array(false, $userCols, true)) {
            Schema::table('users', function (Blueprint $table) use ($userCols) {
                if (!$userCols['account_status']) {
                    $table->string('account_status')->default('active')->index();
                }
                if (!$userCols['suspended_at']) {
                    $table->timestamp('suspended_at')->nullable();
                }
                if (!$userCols['suspended_reason']) {
                    $table->text('suspended_reason')->nullable();
                }
                if (!$userCols['emergency_contact']) {
                    $table->string('emergency_contact')->nullable();
                }
                if (!$userCols['school_or_workplace']) {
                    $table->string('school_or_workplace')->nullable();
                }
            });
        }

        if (!Schema::hasTable('roles')) {
            Schema::create('roles', function (Blueprint $table) {
                $table->id();
                $table->string('slug')->unique();
                $table->string('name');
                $table->text('description')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('permissions')) {
            Schema::create('permissions', function (Blueprint $table) {
                $table->id();
                $table->string('slug')->unique();
                $table->string('name');
                $table->string('module')->default('general');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('permission_role')) {
            Schema::create('permission_role', function (Blueprint $table) {
                $table->foreignId('role_id')->constrained('roles')->onDelete('cascade');
                $table->foreignId('permission_id')->constrained('permissions')->onDelete('cascade');
                $table->primary(['role_id', 'permission_id']);
            });
        }

        if (!Schema::hasTable('user_roles')) {
            Schema::create('user_roles', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
                $table->foreignId('role_id')->constrained('roles')->onDelete('cascade');
                $table->foreignId('assigned_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->unique(['user_id', 'role_id']);
            });
        }

        if (!Schema::hasTable('locations')) {
            Schema::create('locations', function (Blueprint $table) {
                $table->id();
                $table->string('province')->default('Oriental Mindoro')->index();
                $table->string('municipality')->index();
                $table->string('barangay')->nullable()->index();
                $table->string('street_address')->nullable();
                $table->decimal('latitude', 10, 7)->nullable();
                $table->decimal('longitude', 10, 7)->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('amenities')) {
            Schema::create('amenities', function (Blueprint $table) {
                $table->id();
                $table->string('slug')->unique();
                $table->string('name');
                $table->string('category')->default('facilities');
                $table->string('icon')->default('check');
                $table->timestamps();
            });
        }

        $propCols = [
            'location_id' => $this->columnExists('properties', 'location_id'),
            'publication_status' => $this->columnExists('properties', 'publication_status'),
            'province' => $this->columnExists('properties', 'province'),
            'barangay' => $this->columnExists('properties', 'barangay'),
            'curfew_time' => $this->columnExists('properties', 'curfew_time'),
            'gender_policy' => $this->columnExists('properties', 'gender_policy'),
            'advance_months' => $this->columnExists('properties', 'advance_months'),
            'deposit_amount' => $this->columnExists('properties', 'deposit_amount'),
            'electricity_policy' => $this->columnExists('properties', 'electricity_policy'),
            'water_policy' => $this->columnExists('properties', 'water_policy'),
            'visitor_policy' => $this->columnExists('properties', 'visitor_policy'),
            'utilities_policy' => $this->columnExists('properties', 'utilities_policy'),
            'quiet_hours' => $this->columnExists('properties', 'quiet_hours'),
            'furnished' => $this->columnExists('properties', 'furnished'),
            'has_wifi' => $this->columnExists('properties', 'has_wifi'),
            'has_ac' => $this->columnExists('properties', 'has_ac'),
            'electricity_included' => $this->columnExists('properties', 'electricity_included'),
            'water_included' => $this->columnExists('properties', 'water_included'),
            'due_day_of_month' => $this->columnExists('properties', 'due_day_of_month'),
            'rejection_reason' => $this->columnExists('properties', 'rejection_reason'),
            'approved_at' => $this->columnExists('properties', 'approved_at'),
            'approved_by' => $this->columnExists('properties', 'approved_by'),
        ];

        if (in_array(false, $propCols, true)) {
            Schema::table('properties', function (Blueprint $table) use ($driver, $propCols) {
                if (!$propCols['location_id']) {
                    if ($driver === 'sqlite') {
                        $table->unsignedBigInteger('location_id')->nullable();
                    } else {
                        $table->foreignId('location_id')->nullable()->constrained('locations')->nullOnDelete();
                    }
                }
                if (!$propCols['publication_status']) {
                    $table->string('publication_status')->default('pending_verification')->index();
                }
                if (!$propCols['province']) {
                    $table->string('province')->default('Oriental Mindoro')->index();
                }
                if (!$propCols['barangay']) {
                    $table->string('barangay')->nullable()->index();
                }
                if (!$propCols['curfew_time']) {
                    $table->string('curfew_time')->nullable();
                }
                if (!$propCols['gender_policy']) {
                    $table->string('gender_policy')->default('Co-ed / Mixed');
                }
                if (!$propCols['advance_months']) {
                    $table->unsignedSmallInteger('advance_months')->default(1);
                }
                if (!$propCols['deposit_amount']) {
                    $table->decimal('deposit_amount', 10, 2)->nullable();
                }
                if (!$propCols['electricity_policy']) {
                    $table->string('electricity_policy')->nullable();
                }
                if (!$propCols['water_policy']) {
                    $table->string('water_policy')->nullable();
                }
                if (!$propCols['visitor_policy']) {
                    $table->text('visitor_policy')->nullable();
                }
                if (!$propCols['utilities_policy']) {
                    $table->text('utilities_policy')->nullable();
                }
                if (!$propCols['quiet_hours']) {
                    $table->string('quiet_hours')->nullable();
                }
                if (!$propCols['furnished']) {
                    $table->boolean('furnished')->default(false);
                }
                if (!$propCols['has_wifi']) {
                    $table->boolean('has_wifi')->default(false);
                }
                if (!$propCols['has_ac']) {
                    $table->boolean('has_ac')->default(false);
                }
                if (!$propCols['electricity_included']) {
                    $table->boolean('electricity_included')->default(false);
                }
                if (!$propCols['water_included']) {
                    $table->boolean('water_included')->default(false);
                }
                if (!$propCols['due_day_of_month']) {
                    $table->unsignedSmallInteger('due_day_of_month')->default(5);
                }
                if (!$propCols['rejection_reason']) {
                    $table->text('rejection_reason')->nullable();
                }
                if (!$propCols['approved_at']) {
                    $table->timestamp('approved_at')->nullable();
                }
                if (!$propCols['approved_by']) {
                    if ($driver === 'sqlite') {
                        $table->unsignedBigInteger('approved_by')->nullable();
                    } else {
                        $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
                    }
                }
            });
        }

        if ($driver === 'pgsql') {
            DB::statement('ALTER TABLE properties DROP CONSTRAINT IF EXISTS properties_status_check');
            DB::statement("ALTER TABLE properties ADD CONSTRAINT properties_status_check CHECK (status::text = ANY (ARRAY['available'::text, 'full'::text, 'partial'::text, 'reserved'::text, 'maintenance'::text]))");
        }

        if (!Schema::hasTable('house_amenities')) {
            Schema::create('house_amenities', function (Blueprint $table) {
                $table->id();
                $table->foreignId('property_id')->constrained('properties')->onDelete('cascade');
                $table->foreignId('amenity_id')->constrained('amenities')->onDelete('cascade');
                $table->string('notes')->nullable();
                $table->timestamps();
                $table->unique(['property_id', 'amenity_id']);
            });
        }

        if (!Schema::hasTable('house_rules')) {
            Schema::create('house_rules', function (Blueprint $table) {
                $table->id();
                $table->foreignId('property_id')->constrained('properties')->onDelete('cascade');
                $table->string('category')->default('general');
                $table->string('title');
                $table->text('description')->nullable();
                $table->unsignedInteger('sort_order')->default(0);
                $table->timestamps();
            });
        }

        // Backfill publication_status and boolean policy flags cleanly for existing listings.
        $existingProperties = DB::table('properties')->get();
        foreach ($existingProperties as $prop) {
            $amenities = json_decode((string) ($prop->amenities ?? '[]'), true) ?: [];
            $flatAmenities = strtolower(implode(' ', array_map('strval', $amenities)));
            $elecPolicy = strtolower((string) ($prop->electricity_policy ?? ''));
            $waterPolicy = strtolower((string) ($prop->water_policy ?? ''));

            DB::table('properties')
                ->where('id', $prop->id)
                ->update([
                    'publication_status' => $prop->is_verified ? 'published' : 'pending_verification',
                    'approved_at' => $prop->is_verified ? ($prop->updated_at ?? now()) : null,
                    'has_wifi' => str_contains($flatAmenities, 'wi-fi') || str_contains($flatAmenities, 'wifi'),
                    'has_ac' => str_contains($flatAmenities, 'air') || str_contains($flatAmenities, 'aircon'),
                    'furnished' => str_contains($flatAmenities, 'furnished'),
                    'electricity_included' => str_contains($flatAmenities, 'electricity included') || str_contains($elecPolicy, 'included'),
                    'water_included' => str_contains($flatAmenities, 'water included') || str_contains($waterPolicy, 'included'),
                ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('house_rules');
        Schema::dropIfExists('house_amenities');
        Schema::dropIfExists('amenities');
        Schema::dropIfExists('user_roles');
        Schema::dropIfExists('permission_role');
        Schema::dropIfExists('permissions');
        Schema::dropIfExists('roles');
        Schema::dropIfExists('locations');
    }
};
