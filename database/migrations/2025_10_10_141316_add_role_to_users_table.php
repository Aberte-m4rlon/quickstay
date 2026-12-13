<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Existing fields
            $table->string('role')->default('renter'); // 'admin', 'owner', 'renter'
            $table->boolean('is_verified')->default(false);

            // ✅ Newly added fields for owner registration
            $table->string('phone')->nullable();
            $table->string('valid_id')->nullable();

            // ✅ Added address field for owner location restriction
            $table->string('address')->nullable();

            // ✅ Added Veriff session ID for ID verification tracking
            $table->string('veriff_session_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $cols = ['phone', 'valid_id', 'role', 'is_verified', 'address', 'veriff_session_id'];
        if (DB::connection()->getDriverName() === 'sqlite') {
            $existing = array_map(fn ($row) => $row->name ?? null, DB::select('PRAGMA table_info("users")'));
            $toDrop = array_values(array_intersect($cols, $existing));
        } else {
            $toDrop = array_values(array_filter($cols, fn (string $c) => Schema::hasColumn('users', $c)));
        }

        if ($toDrop !== []) {
            Schema::table('users', function (Blueprint $table) use ($toDrop) {
                $table->dropColumn($toDrop);
            });
        }
    }
};
