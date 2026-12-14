<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VerificationDocument extends Model
{
    protected $fillable = [
        'owner_verification_id',
        'user_id',
        'document_type',
        'file_path',
        'original_name',
        'status',
        'notes',
    ];

    public function verification()
    {
        return $this->belongsTo(OwnerVerification::class, 'owner_verification_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
