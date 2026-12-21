<?php

namespace App\Models\Concerns;

use App\Models\Amenity;
use App\Models\Bedspace;
use App\Models\BillingSetting;
use App\Models\Expense;
use App\Models\HouseRule;
use App\Models\Location;
use App\Models\MaintenanceRequest;
use App\Models\RentalApplication;
use App\Models\RentalContract;
use App\Models\RentInvoice;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\SupportTicket;
use App\Models\TenantRecord;
use Illuminate\Database\Eloquent\Builder;

trait HasBoardingHouseWorkflows
{
    public function billingSettings()
    {
        return $this->hasMany(BillingSetting::class, 'property_id');
    }

    public function locationRecord()
    {
        return $this->belongsTo(Location::class, 'location_id');
    }

    public function houseAmenities()
    {
        return $this->belongsToMany(Amenity::class, 'house_amenities')->withPivot('notes')->withTimestamps();
    }

    public function houseRulesList()
    {
        return $this->hasMany(HouseRule::class, 'property_id')->orderBy('sort_order');
    }

    public function rooms()
    {
        return $this->hasMany(Room::class, 'property_id')->orderBy('room_number');
    }

    public function bedspaces()
    {
        return $this->hasMany(Bedspace::class, 'property_id')->orderBy('room_id')->orderBy('bed_code');
    }

    public function rentalApplications()
    {
        return $this->hasMany(RentalApplication::class, 'property_id')->latest();
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class, 'property_id')->latest();
    }

    public function tenantRecords()
    {
        return $this->hasMany(TenantRecord::class, 'property_id')->latest();
    }

    public function rentalContracts()
    {
        return $this->hasMany(RentalContract::class, 'property_id')->latest();
    }

    public function rentInvoices()
    {
        return $this->hasMany(RentInvoice::class, 'property_id')->latest('due_date');
    }

    public function expenses()
    {
        return $this->hasMany(Expense::class, 'property_id')->latest('expense_date');
    }

    public function maintenanceRequests()
    {
        return $this->hasMany(MaintenanceRequest::class, 'property_id')->latest();
    }

    public function supportTickets()
    {
        return $this->hasMany(SupportTicket::class, 'property_id')->latest();
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_verified', true)
            ->where(function (Builder $q) {
                $q->where('publication_status', 'published')
                    ->orWhereNull('publication_status');
            });
    }

    protected ?int $cachedAvailableBedspacesCount = null;

    public function availableBedspacesCount(): int
    {
        if ($this->cachedAvailableBedspacesCount !== null) {
            return $this->cachedAvailableBedspacesCount;
        }

        if ($this->relationLoaded('bedspaces')) {
            return $this->cachedAvailableBedspacesCount = $this->bedspaces
                ->where('status', 'available')
                ->whereNull('active_tenant_id')
                ->count();
        }

        if ($this->relationLoaded('rooms') && $this->rooms->every(fn ($room) => $room->relationLoaded('bedspaces'))) {
            $roomBeds = $this->rooms->flatMap->bedspaces;
            if ($roomBeds->isNotEmpty()) {
                return $this->cachedAvailableBedspacesCount = $roomBeds
                    ->where('status', 'available')
                    ->whereNull('active_tenant_id')
                    ->count();
            }
            return $this->cachedAvailableBedspacesCount = (int) ($this->available_rooms ?? 0);
        }

        $count = $this->bedspaces()->where('status', 'available')->whereNull('active_tenant_id')->count();
        if ($count > 0 || $this->bedspaces()->count() > 0) {
            return $this->cachedAvailableBedspacesCount = $count;
        }
        return $this->cachedAvailableBedspacesCount = (int) ($this->available_rooms ?? 0);
    }

    public function syncAvailabilityFromBedspaces(): void
    {
        $this->cachedAvailableBedspacesCount = null;

        $beds = $this->bedspaces()->get();
        if ($beds->isEmpty()) {
            return;
        }

        $total = $beds->count();
        $availCount = $beds->where('status', 'available')->whereNull('active_tenant_id')->count();
        $reservedCount = $beds->where('status', 'reserved')->count();
        $occupiedCount = $beds->filter(fn ($b) => $b->status === 'occupied' || $b->active_tenant_id !== null)->count();
        $maintCount = $beds->where('status', 'maintenance')->count();

        if ($availCount === $total) {
            $nextStatus = 'available';
        } elseif ($availCount > 0) {
            $nextStatus = 'partial';
        } elseif ($maintCount === $total) {
            $nextStatus = 'maintenance';
        } elseif ($reservedCount > 0 && $occupiedCount === 0) {
            $nextStatus = 'reserved';
        } else {
            $nextStatus = 'full';
        }

        $this->update([
            'available_rooms' => $availCount,
            'capacity' => $total,
            'status' => $nextStatus,
        ]);

        $this->cachedAvailableBedspacesCount = $availCount;

        \Illuminate\Support\Facades\Cache::forget('qs_home_public_v2');
        \Illuminate\Support\Facades\Cache::forget('qs_about_stats_v1');
    }

    public function availabilityLabel(): string
    {
        return match ($this->status) {
            'full' => 'Fully Occupied',
            'reserved' => 'Reserved',
            'maintenance' => 'Maintenance',
            'partial' => 'Limited Slots',
            default => 'Available',
        };
    }
}
