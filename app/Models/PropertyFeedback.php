<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PropertyFeedback extends Model
{
    use HasFactory;

    protected $table = 'property_feedback';

    protected $fillable = ['property_id', 'user_id', 'rating', 'comment'];

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
