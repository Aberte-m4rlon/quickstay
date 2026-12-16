<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'pgsql') {
            if (Schema::hasTable('properties') && Schema::hasColumn('properties', 'image_url')) {
                DB::statement('ALTER TABLE properties ALTER COLUMN image_url TYPE TEXT');
            }
            if (Schema::hasTable('property_images') && Schema::hasColumn('property_images', 'path')) {
                DB::statement('ALTER TABLE property_images ALTER COLUMN path TYPE TEXT');
            }

            // Ensure PostgreSQL primary-key sequences are synchronized past any explicitly seeded rows
            foreach (['users', 'roles', 'locations', 'properties', 'property_images', 'rooms', 'bedspaces', 'audit_logs', 'notifications'] as $table) {
                if (!Schema::hasTable($table)) {
                    continue;
                }
                DB::statement(
                    "SELECT setval(pg_get_serial_sequence('{$table}', 'id'), COALESCE((SELECT MAX(id) FROM \"{$table}\"), 0) + 1, false) WHERE pg_get_serial_sequence('{$table}', 'id') IS NOT NULL"
                );
            }
        } else {
            if (Schema::hasTable('properties') && Schema::hasColumn('properties', 'image_url')) {
                Schema::table('properties', function (Blueprint $table) {
                    $table->text('image_url')->nullable()->change();
                });
            }
            if (Schema::hasTable('property_images') && Schema::hasColumn('property_images', 'path')) {
                Schema::table('property_images', function (Blueprint $table) {
                    $table->text('path')->change();
                });
            }
        }
    }

    public function down(): void
    {
        // Non-destructive column widening & sequence alignment
    }
};
