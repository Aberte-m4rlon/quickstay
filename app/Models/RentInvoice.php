<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RentInvoice extends Model
{
    protected $fillable = [
        'invoice_number',
        'contract_id',
        'property_id',
        'room_id',
        'bedspace_id',
        'tenant_user_id',
        'owner_id',
        'billing_period',
        'billing_month',
        'billing_year',
        'due_date',
        'rent_amount',
        'utilities_amount',
        'other_charges',
        'credits_amount',
        'late_fee',
        'total_amount',
        'paid_amount',
        'status',
        'notes',
        'reminded_at',
    ];

    protected $casts = [
        'due_date' => 'date',
        'billing_month' => 'integer',
        'billing_year' => 'integer',
        'rent_amount' => 'float',
        'utilities_amount' => 'float',
        'other_charges' => 'float',
        'credits_amount' => 'float',
        'late_fee' => 'float',
        'total_amount' => 'float',
        'paid_amount' => 'float',
        'reminded_at' => 'datetime',
    ];

    public function contract()
    {
        return $this->belongsTo(RentalContract::class, 'contract_id');
    }

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function bedspace()
    {
        return $this->belongsTo(Bedspace::class);
    }

    public function tenant()
    {
        return $this->belongsTo(User::class, 'tenant_user_id');
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class, 'invoice_id')->latest();
    }

    public function remainingBalance(): float
    {
        return max(0, round($this->total_amount - $this->paid_amount, 2));
    }

    public function isEffectivelyOverdue(): bool
    {
        if (in_array($this->status, ['paid', 'refunded'], true)) {
            return false;
        }
        return $this->status === 'overdue' || ($this->due_date && $this->due_date->isPast() && $this->remainingBalance() > 0);
    }
}
