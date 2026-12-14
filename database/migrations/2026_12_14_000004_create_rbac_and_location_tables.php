<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $driver = DB::connection()->getDriverName();

        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'account_status')) {
                $table->string('account_status')->default('active')->index();
            }
            if (!Schema::hasColumn('users', 'suspended_at')) {
                $table->timestamp('suspended_at')->nullable();
            }
            if (!Schema::hasColumn('users', 'suspended_reason')) {
                $table->text('suspended_reason')->nullable();
            }
            if (!Schema::hasColumn('users', 'emergency_contact')) {
                $table->string('emergency_contact')->nullable();
            }
            if (!Schema::hasColumn('users', 'school_or_workplace')) {
                $table->string('school_or_workplace')->nullable();
            }
        });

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

        Schema::table('properties', function (Blueprint $table) use ($driver) {
            if (!Schema::hasColumn('properties', 'location_id')) {
                if ($driver === 'sqlite') {
                    $table->unsignedBigInteger('location_id')->nullable();
                } else {
                    $table->foreignId('location_id')->nullable()->constrained('locations')->nullOnDelete();
                }
            }
            if (!Schema::hasColumn('properties', 'publication_status')) {
                $table->string('publication_status')->default('pending_verification')->index();
            }
            if (!Schema::hasColumn('properties', 'province')) {
                $table->string('province')->default('Oriental Mindoro')->index();
            }
            if (!Schema::hasColumn('properties', 'barangay')) {
                $table->string('barangay')->nullable()->index();
            }
            if (!Schema::hasColumn('properties', 'curfew_time')) {
                $table->string('curfew_time')->nullable();
            }
            if (!Schema::hasColumn('properties', 'gender_policy')) {
                $table->string('gender_policy')->default('Co-ed / Mixed');
            }
            if (!Schema::hasColumn('properties', 'advance_months')) {
                $table->unsignedSmallInteger('advance_months')->default(1);
            }
            if (!Schema::hasColumn('properties', 'deposit_amount')) {
                $table->decimal('deposit_amount', 10, 2)->nullable();
            }
            if (!Schema::hasColumn('properties', 'electricity_policy')) {
                $table->string('electricity_policy')->nullable();
            }
            if (!Schema::hasColumn('properties', 'water_policy')) {
                $table->string('water_policy')->nullable();
            }
            if (!Schema::hasColumn('properties', 'visitor_policy')) {
                $table->text('visitor_policy')->nullable();
            }
            if (!Schema::hasColumn('properties', 'utilities_policy')) {
                $table->text('utilities_policy')->nullable();
            }
            if (!Schema::hasColumn('properties', 'quiet_hours')) {
                $table->string('quiet_hours')->nullable();
            }
            if (!Schema::hasColumn('properties', 'furnished')) {
                $table->boolean('furnished')->default(false);
            }
            if (!Schema::hasColumn('properties', 'has_wifi')) {
                $table->boolean('has_wifi')->default(false);
            }
            if (!Schema::hasColumn('properties', 'has_ac')) {
                $table->boolean('has_ac')->default(false);
            }
            if (!Schema::hasColumn('properties', 'electricity_included')) {
                $table->boolean('electricity_included')->default(false);
            }
            if (!Schema::hasColumn('properties', 'water_included')) {
                $table->boolean('water_included')->default(false);
            }
            if (!Schema::hasColumn('properties', 'due_day_of_month')) {
                $table->unsignedSmallInteger('due_day_of_month')->default(5);
            }
            if (!Schema::hasColumn('properties', 'rejection_reason')) {
                $table->text('rejection_reason')->nullable();
            }
            if (!Schema::hasColumn('properties', 'approved_at')) {
                $table->timestamp('approved_at')->nullable();
            }
            if (!Schema::hasColumn('properties', 'approved_by')) {
                if ($driver === 'sqlite') {
                    $table->unsignedBigInteger('approved_by')->nullable();
                } else {
                    $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
                }
            }
        });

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
