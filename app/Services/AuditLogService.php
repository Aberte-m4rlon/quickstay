<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;

class AuditLogService
{
    public static function record(
        ?User $actor,
        string $action,
        string $entityType,
        ?int $entityId = null,
        array $metadata = [],
        ?Request $request = null
    ): AuditLog {
        $req = $request ?? (app()->bound('request') ? request() : null);

        return AuditLog::create([
            'actor_id' => $actor?->id,
            'actor_role' => $actor?->role ?? 'system',
            'action' => $action,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'ip_address' => $req?->ip(),
            'metadata' => $metadata,
            'created_at' => now(),
        ]);
    }
}
