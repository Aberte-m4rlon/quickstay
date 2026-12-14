<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $fillable = [
        'reservation_code',
        'property_id',
        'room_id',
        'bedspace_id',
        'tenant_id',
        'application_id',
        'reserved_from',
        'reserved_until',
        'expires_at',
        'reservation_fee',
        'payment_status',
        'status',
        'cancellation_reason',
        'confirmed_at',
    ];

    protected $casts = [
        'reserved_from' => 'date',
        'reserved_until' => 'date',
        'expires_at' => 'datetime',
        'confirmed_at' => 'datetime',
        'reservation_fee' => 'float',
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
        return $this->belongsTo(User::class, 'tenant_id');
    }

    public function application()
    {
        return $this->belongsTo(RentalApplication::class, 'application_id');
    }
}
