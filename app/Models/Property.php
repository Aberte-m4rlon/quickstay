<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    use HasFactory;

    protected $fillable = [
        'owner_id',
        'renter_id',
        'title',
        'property_type',
        'address',
        'city',
        'description',
        'price',
        'capacity',
        'available_rooms',
        'latitude',
        'longitude',
        'amenities',
        'rules',
        'status',
        'is_verified',
        'is_featured',
        'image_url',
    ];

    protected $casts = [
        'amenities' => 'array',
        'is_verified' => 'boolean',
        'is_featured' => 'boolean',
        'price' => 'float',
        'latitude' => 'float',
        'longitude' => 'float',
        'capacity' => 'integer',
        'available_rooms' => 'integer',
    ];

    public function getDisplayImageAttribute(): string
    {
        if (!empty($this->image_url)) {
            if (str_starts_with($this->image_url, 'http://')
                || str_starts_with($this->image_url, 'https://')
                || str_starts_with($this->image_url, 'data:')
                || str_starts_with($this->image_url, '/')) {
                return $this->image_url;
            }
            return asset('storage/' . ltrim($this->image_url, '/'));
        }

        return '/images/properties/studio-bgc.jpg';
    }

    public function getAverageRatingAttribute(): float
    {
        if ($this->relationLoaded('feedbacks')) {
            return round((float) ($this->feedbacks->avg('rating') ?? 0), 1);
        }
        return round((float) ($this->feedbacks()->avg('rating') ?? 0), 1);
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function renter()
    {
        return $this->belongsTo(User::class, 'renter_id');
    }

    public function images()
    {
        return $this->hasMany(PropertyImage::class);
    }

    public function feedbacks()
    {
        return $this->hasMany(PropertyFeedback::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function roommates()
    {
        return $this->hasMany(Roommate::class);
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    public function inquiries()
    {
        return $this->hasMany(Inquiry::class);
    }
}
