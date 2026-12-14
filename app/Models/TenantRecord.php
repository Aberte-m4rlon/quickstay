<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TenantRecord extends Model
{
    protected $table = 'tenants';

    protected $fillable = [
        'user_id',
        'property_id',
        'owner_id',
        'room_id',
        'bedspace_id',
        'status',
        'move_in_date',
        'expected_move_out_date',
        'actual_move_out_date',
        'emergency_contact',
        'school_or_workplace',
        'notes',
    ];

    protected $casts = [
        'move_in_date' => 'date',
        'expected_move_out_date' => 'date',
        'actual_move_out_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function bedspace()
    {
        return $this->belongsTo(Bedspace::class);
    }

    public function contracts()
    {
        return $this->hasMany(RentalContract::class, 'tenant_record_id');
    }
}
