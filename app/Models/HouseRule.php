<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HouseRule extends Model
{
    protected $fillable = ['property_id', 'category', 'title', 'description', 'sort_order'];

    public function property()
    {
        return $this->belongsTo(Property::class);
    }
}
