<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'receipt_number',
        'invoice_id',
        'contract_id',
        'reservation_id',
        'tenant_record_id',
        'tenant_user_id',
        'owner_id',
        'property_id',
        'amount',
        'allocated_amount',
        'method',
        'payment_type',
        'reference_number',
        'idempotency_key',
        'status',
        'is_manual',
        'paid_at',
        'verified_by',
        'verified_at',
        'recorded_by',
        'rejected_reason',
        'refunded_at',
        'notes',
        'proof_url',
    ];

    protected $casts = [
        'amount' => 'float',
        'allocated_amount' => 'float',
        'is_manual' => 'boolean',
        'paid_at' => 'datetime',
        'verified_at' => 'datetime',
        'refunded_at' => 'datetime',
    ];

    public function invoice()
    {
        return $this->belongsTo(RentInvoice::class, 'invoice_id');
    }

    public function contract()
    {
        return $this->belongsTo(RentalContract::class, 'contract_id');
    }

    public function reservation()
    {
        return $this->belongsTo(Reservation::class, 'reservation_id');
    }

    public function tenantRecord()
    {
        return $this->belongsTo(TenantRecord::class, 'tenant_record_id');
    }

    public function tenant()
    {
        return $this->belongsTo(User::class, 'tenant_user_id');
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function recorder()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function events()
    {
        return $this->hasMany(PaymentEvent::class, 'payment_id')->orderBy('created_at');
    }

    public function allocations()
    {
        return $this->hasMany(PaymentAllocation::class, 'payment_id');
    }

    public function adjustments()
    {
        return $this->hasMany(PaymentAdjustment::class, 'payment_id')->latest();
    }
}
