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
        if (!Schema::hasTable('inquiries')) {
            return;
        }

        $hasMoveIn = $this->columnExists('inquiries', 'preferred_move_in');
        $hasOccupants = $this->columnExists('inquiries', 'occupants');
        $hasContact = $this->columnExists('inquiries', 'contact_number');
        $hasDecision = $this->columnExists('inquiries', 'decision');
        $hasHostNotes = $this->columnExists('inquiries', 'host_notes');
        $hasRespondedAt = $this->columnExists('inquiries', 'responded_at');

        if (!$hasMoveIn || !$hasOccupants || !$hasContact || !$hasDecision || !$hasHostNotes || !$hasRespondedAt) {
            Schema::table('inquiries', function (Blueprint $table) use ($hasMoveIn, $hasOccupants, $hasContact, $hasDecision, $hasHostNotes, $hasRespondedAt) {
                if (!$hasMoveIn) {
                    $table->date('preferred_move_in')->nullable()->after('message');
                }
                if (!$hasOccupants) {
                    $table->integer('occupants')->default(1)->after('preferred_move_in');
                }
                if (!$hasContact) {
                    $table->string('contact_number', 30)->nullable()->after('occupants');
                }
                if (!$hasDecision) {
                    $table->string('decision', 20)->default('pending')->after('status');
                }
                if (!$hasHostNotes) {
                    $table->text('host_notes')->nullable()->after('decision');
                }
                if (!$hasRespondedAt) {
                    $table->timestamp('responded_at')->nullable()->after('host_notes');
                }
            });
        }
    }

    public function down(): void
    {
        $cols = array_values(array_filter(
            ['preferred_move_in', 'occupants', 'contact_number', 'decision', 'host_notes', 'responded_at'],
            fn (string $col) => $this->columnExists('inquiries', $col)
        ));

        if ($cols !== []) {
            Schema::table('inquiries', function (Blueprint $table) use ($cols) {
                $table->dropColumn($cols);
            });
        }
    }
};
