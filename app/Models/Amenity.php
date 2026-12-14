<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Amenity extends Model
{
    protected $fillable = ['slug', 'name', 'category', 'icon'];

    public function properties()
    {
        return $this->belongsToMany(Property::class, 'house_amenities')->withPivot('notes')->withTimestamps();
    }
}
