<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    protected $fillable = [
        'property_id',
        'room_number',
        'room_type',
        'capacity',
        'monthly_rate',
        'deposit_amount',
        'advance_amount',
        'status',
        'floor_label',
        'description',
    ];

    protected $casts = [
        'capacity' => 'integer',
        'monthly_rate' => 'float',
        'deposit_amount' => 'float',
        'advance_amount' => 'float',
    ];

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function bedspaces()
    {
        return $this->hasMany(Bedspace::class)->orderBy('id');
    }

    public function availableBedspaces()
    {
        return $this->hasMany(Bedspace::class)->where('status', 'available')->whereNull('active_tenant_id');
    }

    public function activeOccupantsCount(): int
    {
        return $this->bedspaces()->where('status', 'occupied')->count();
    }

    public function roomTypeLabel(): string
    {
        return match ($this->room_type) {
            'private_room' => 'Private Room',
            'shared_room' => 'Shared Room',
            'dormitory' => 'Dormitory',
            'bedspace_room' => 'Bedspace Room',
            default => ucfirst(str_replace('_', ' ', (string) $this->room_type)),
        };
    }

    public function recalculateStatus(): void
    {
        $beds = $this->bedspaces()->get();
        if ($beds->isEmpty()) {
            return;
        }
        $available = $beds->where('status', 'available')->whereNull('active_tenant_id')->count();
        $reserved = $beds->where('status', 'reserved')->count();
        $occupied = $beds->filter(fn ($b) => $b->status === 'occupied' || $b->active_tenant_id !== null)->count();
        $maintenance = $beds->where('status', 'maintenance')->count();

        if ($available > 0) {
            $next = 'available';
        } elseif ($occupied > 0) {
            $next = 'occupied';
        } elseif ($reserved > 0) {
            $next = 'reserved';
        } elseif ($maintenance === $beds->count()) {
            $next = 'maintenance';
        } else {
            $next = $this->status;
        }

        if ($this->status !== $next && $this->status !== 'maintenance') {
            $this->update(['status' => $next]);
        }
    }
}
