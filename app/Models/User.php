<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_verified',
        'phone',
        'contact_number',
        'valid_id',
        'address',
        'bio',
        'profile_photo',
        'avatar',
        'veriff_session_id',
        'email_verified_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_verified' => 'boolean',
    ];

    public function getAvatarUrlAttribute(): ?string
    {
        $photo = $this->avatar ?: $this->profile_photo;
        if (!$photo) {
            return null;
        }
        if (str_starts_with($photo, 'http://') || str_starts_with($photo, 'https://') || str_starts_with($photo, 'data:') || str_starts_with($photo, '/')) {
            return $photo;
        }
        return asset('storage/' . ltrim($photo, '/'));
    }

    public function getInitialsAttribute(): string
    {
        $words = preg_split('/\s+/', trim($this->name ?: 'U'));
        $initials = '';
        foreach (array_slice($words, 0, 2) as $word) {
            $initials .= mb_strtoupper(mb_substr($word, 0, 1));
        }
        return $initials ?: 'U';
    }

    public function properties()
    {
        return $this->hasMany(Property::class, 'owner_id');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function inquiries()
    {
        return $this->hasMany(Inquiry::class);
    }

    public function feedbacks()
    {
        return $this->hasMany(PropertyFeedback::class);
    }

    public function messagesSent()
    {
        return $this->hasMany(Message::class, 'user_id');
    }

    public function messagesReceived()
    {
        return $this->hasMany(Message::class, 'receiver_id');
    }

    public function allMessages()
    {
        return $this->messagesSent->merge($this->messagesReceived);
    }
}
