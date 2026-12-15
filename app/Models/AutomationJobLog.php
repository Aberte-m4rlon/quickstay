<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AutomationJobLog extends Model
{
    protected $fillable = [
        'job_name',
        'run_key',
        'status',
        'processed_count',
        'details',
        'error_message',
        'started_at',
        'finished_at',
    ];

    protected $casts = [
        'processed_count' => 'integer',
        'details' => 'array',
        'started_at' => 'datetime',
        'finished_at' => 'datetime',
    ];
}
