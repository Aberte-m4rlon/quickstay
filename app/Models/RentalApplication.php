<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RentalApplication extends Model
{
    protected $fillable = [
        'application_number',
        'property_id',
        'room_id',
        'bedspace_id',
        'tenant_id',
        'inquiry_id',
        'requested_move_in',
        'duration_months',
        'occupants_count',
        'applicant_phone',
        'emergency_contact',
        'occupation_or_school',
        'message',
        'status',
        'decision_reason',
        'reviewed_by',
        'reviewed_at',
    ];

    protected $casts = [
        'requested_move_in' => 'date',
        'reviewed_at' => 'datetime',
        'duration_months' => 'integer',
        'occupants_count' => 'integer',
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

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function reservation()
    {
        return $this->hasOne(Reservation::class, 'application_id');
    }

    public function contract()
    {
        return $this->hasOne(RentalContract::class, 'application_id');
    }
}
