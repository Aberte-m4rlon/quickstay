<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    use HasFactory;

    protected $fillable = [
        'property_id',
        'user_id',
        'message',
        'preferred_move_in',
        'occupants',
        'contact_number',
        'status',
        'decision',
        'host_notes',
        'responded_at',
    ];

    protected $casts = [
        'preferred_move_in' => 'date',
        'occupants' => 'integer',
        'responded_at' => 'datetime',
    ];

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
