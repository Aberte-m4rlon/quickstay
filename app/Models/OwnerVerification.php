<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OwnerVerification extends Model
{
    protected $fillable = [
        'user_id',
        'business_name',
        'business_address',
        'government_id_type',
        'government_id_number',
        'status',
        'reviewed_by',
        'reviewed_at',
        'rejection_reason',
        'notes',
    ];

    protected $casts = [
        'reviewed_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function documents()
    {
        return $this->hasMany(VerificationDocument::class, 'owner_verification_id');
    }
}
