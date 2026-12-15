<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaintenanceRequest extends Model
{
    protected $fillable = [
        'property_id',
        'room_id',
        'bedspace_id',
        'tenant_user_id',
        'owner_id',
        'category',
        'title',
        'description',
        'photo_url',
        'priority',
        'status',
        'cost',
        'expense_id',
        'resolution_notes',
        'approved_at',
        'started_at',
        'resolved_at',
    ];

    protected $casts = [
        'cost' => 'float',
        'approved_at' => 'datetime',
        'started_at' => 'datetime',
        'resolved_at' => 'datetime',
    ];

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function bedspace()
    {
        return $this->belongsTo(Bedspace::class);
    }

    public function tenant()
    {
        return $this->belongsTo(User::class, 'tenant_user_id');
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function expense()
    {
        return $this->belongsTo(Expense::class, 'expense_id');
    }
}
