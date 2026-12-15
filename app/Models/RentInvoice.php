<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class RentInvoice extends Model
{
    protected $fillable = [
        'invoice_number',
        'contract_id',
        'tenant_record_id',
        'property_id',
        'room_id',
        'bedspace_id',
        'tenant_user_id',
        'owner_id',
        'billing_period',
        'billing_period_start',
        'billing_period_end',
        'billing_month',
        'billing_year',
        'due_date',
        'previous_balance',
        'rent_amount',
        'electricity_charge',
        'water_charge',
        'wifi_charge',
        'maintenance_charge',
        'utilities_amount',
        'other_charges',
        'discount_amount',
        'advance_applied',
        'credits_amount',
        'late_fee',
        'subtotal',
        'total_amount',
        'paid_amount',
        'remaining_balance',
        'status',
        'is_auto_generated',
        'notes',
        'issued_at',
        'reminded_at',
        'reminder_sent_at',
        'overdue_notified_at',
        'cancelled_at',
        'carried_into_invoice_id',
    ];

    protected $casts = [
        'due_date' => 'date',
        'billing_period_start' => 'date',
        'billing_period_end' => 'date',
        'billing_month' => 'integer',
        'billing_year' => 'integer',
        'previous_balance' => 'float',
        'rent_amount' => 'float',
        'electricity_charge' => 'float',
        'water_charge' => 'float',
        'wifi_charge' => 'float',
        'maintenance_charge' => 'float',
        'utilities_amount' => 'float',
        'other_charges' => 'float',
        'discount_amount' => 'float',
        'advance_applied' => 'float',
        'credits_amount' => 'float',
        'late_fee' => 'float',
        'subtotal' => 'float',
        'total_amount' => 'float',
        'paid_amount' => 'float',
        'remaining_balance' => 'float',
        'is_auto_generated' => 'boolean',
        'issued_at' => 'datetime',
        'reminded_at' => 'datetime',
        'reminder_sent_at' => 'datetime',
        'overdue_notified_at' => 'datetime',
        'cancelled_at' => 'datetime',
    ];

    public function contract()
    {
        return $this->belongsTo(RentalContract::class, 'contract_id');
    }

    public function tenantRecord()
    {
        return $this->belongsTo(TenantRecord::class, 'tenant_record_id');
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

    public function items()
    {
        return $this->hasMany(InvoiceItem::class, 'invoice_id')->orderBy('id');
    }

    public function allocations()
    {
        return $this->hasMany(PaymentAllocation::class, 'invoice_id')->orderBy('id');
    }

    public function adjustments()
    {
        return $this->hasMany(PaymentAdjustment::class, 'invoice_id')->latest();
    }

    public function carriedIntoInvoice()
    {
        return $this->belongsTo(self::class, 'carried_into_invoice_id');
    }

    public function remainingBalance(): float
    {
        return max(0, round((float) $this->total_amount - (float) $this->paid_amount, 2));
    }

    public function isPartiallyPaid(): bool
    {
        return (float) $this->paid_amount > 0 && $this->remainingBalance() > 0;
    }

    public function overdueDays(int $graceDays = 0): int
    {
        if (!$this->due_date || in_array($this->status, ['paid', 'cancelled', 'refunded'], true) || $this->remainingBalance() <= 0) {
            return 0;
        }
        $cutoff = $this->due_date->copy()->addDays($graceDays)->startOfDay();
        $today = Carbon::now('Asia/Manila')->startOfDay();

        return $today->gt($cutoff) ? (int) $cutoff->diffInDays($today) : 0;
    }

    public function isEffectivelyOverdue(int $graceDays = 0): bool
    {
        if (in_array($this->status, ['paid', 'refunded', 'cancelled'], true)) {
            return false;
        }
        return $this->status === 'overdue' || ($this->overdueDays($graceDays) > 0 && $this->remainingBalance() > 0);
    }
}
