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

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $hasPropertyType = $this->columnExists('properties', 'property_type');
        $hasCity = $this->columnExists('properties', 'city');
        $hasFeatured = $this->columnExists('properties', 'is_featured');

        if (!$hasPropertyType || !$hasCity || !$hasFeatured) {
            Schema::table('properties', function (Blueprint $table) use ($hasPropertyType, $hasCity, $hasFeatured) {
                if (!$hasPropertyType) {
                    $table->string('property_type')->default('Apartment')->after('title');
                }
                if (!$hasCity) {
                    $table->string('city')->nullable()->after('address');
                }
                if (!$hasFeatured) {
                    $table->boolean('is_featured')->default(false)->after('is_verified');
                }
            });
        }

        $hasAvatar = $this->columnExists('users', 'avatar');
        $hasContact = $this->columnExists('users', 'contact_number');
        $hasBio = $this->columnExists('users', 'bio');

        if (!$hasAvatar || !$hasContact || !$hasBio) {
            Schema::table('users', function (Blueprint $table) use ($hasAvatar, $hasContact, $hasBio) {
                if (!$hasAvatar) {
                    $table->string('avatar')->nullable()->after('profile_photo');
                }
                if (!$hasContact) {
                    $table->string('contact_number')->nullable()->after('phone');
                }
                if (!$hasBio) {
                    $table->text('bio')->nullable()->after('address');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $dropProps = array_values(array_filter(
            ['property_type', 'city', 'is_featured'],
            fn (string $col) => $this->columnExists('properties', $col)
        ));

        if ($dropProps !== []) {
            Schema::table('properties', function (Blueprint $table) use ($dropProps) {
                $table->dropColumn($dropProps);
            });
        }

        $dropUsers = array_values(array_filter(
            ['avatar', 'contact_number', 'bio'],
            fn (string $col) => $this->columnExists('users', $col)
        ));

        if ($dropUsers !== []) {
            Schema::table('users', function (Blueprint $table) use ($dropUsers) {
                $table->dropColumn($dropUsers);
            });
        }
    }
};
