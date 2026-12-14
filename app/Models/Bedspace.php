<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bedspace extends Model
{
    protected $fillable = [
        'room_id',
        'property_id',
        'bed_code',
        'monthly_rate',
        'status',
        'active_tenant_id',
        'occupied_at',
        'notes',
    ];

    protected $casts = [
        'monthly_rate' => 'float',
        'occupied_at' => 'datetime',
    ];

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function activeTenant()
    {
        return $this->belongsTo(User::class, 'active_tenant_id');
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    public function isAvailableForBooking(): bool
    {
        return $this->status === 'available' && $this->active_tenant_id === null;
    }
}
