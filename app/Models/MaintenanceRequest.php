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
        'title',
        'description',
        'priority',
        'status',
        'cost',
        'resolution_notes',
        'resolved_at',
    ];

    protected $casts = [
        'cost' => 'float',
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
}
