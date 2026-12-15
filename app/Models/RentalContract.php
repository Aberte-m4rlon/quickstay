<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RentalContract extends Model
{
    protected $fillable = [
        'contract_number',
        'property_id',
        'room_id',
        'bedspace_id',
        'tenant_user_id',
        'owner_id',
        'tenant_record_id',
        'application_id',
        'parent_contract_id',
        'start_date',
        'end_date',
        'monthly_rent',
        'security_deposit',
        'advance_payment',
        'due_day',
        'billing_frequency',
        'late_fee_permitted',
        'late_fee_amount',
        'utilities_terms',
        'house_rules_snapshot',
        'additional_agreements',
        'status',
        'renewal_count',
        'renewal_requested_at',
        'move_out_notice_at',
        'move_out_reason',
        'move_out_settlement_notes',
        'ended_at',
        'terminated_at',
        'termination_reason',
        'amended_at',
        'signed_at',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'monthly_rent' => 'float',
        'security_deposit' => 'float',
        'advance_payment' => 'float',
        'due_day' => 'integer',
        'late_fee_permitted' => 'boolean',
        'late_fee_amount' => 'float',
        'renewal_count' => 'integer',
        'renewal_requested_at' => 'datetime',
        'move_out_notice_at' => 'datetime',
        'ended_at' => 'datetime',
        'terminated_at' => 'datetime',
        'amended_at' => 'datetime',
        'signed_at' => 'datetime',
    ];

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

    public function tenantRecord()
    {
        return $this->belongsTo(TenantRecord::class, 'tenant_record_id');
    }

    public function parentContract()
    {
        return $this->belongsTo(self::class, 'parent_contract_id');
    }

    public function renewals()
    {
        return $this->hasMany(self::class, 'parent_contract_id')->latest();
    }

    public function invoices()
    {
        return $this->hasMany(RentInvoice::class, 'contract_id')->latest('due_date');
    }

    public function depositLedgers()
    {
        return $this->hasMany(DepositLedger::class, 'contract_id')->latest();
    }

    public function isExpiringSoon(int $days = 30): bool
    {
        if (!in_array($this->status, ['active', 'pending_renewal'], true) || !$this->end_date) {
            return false;
        }
        return $this->end_date->isFuture() && $this->end_date->diffInDays(now()) <= $days;
    }
}
