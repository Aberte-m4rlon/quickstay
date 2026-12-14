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
        'start_date',
        'end_date',
        'monthly_rent',
        'security_deposit',
        'advance_payment',
        'due_day',
        'utilities_terms',
        'house_rules_snapshot',
        'status',
        'renewal_requested_at',
        'move_out_notice_at',
        'move_out_reason',
        'ended_at',
        'signed_at',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'monthly_rent' => 'float',
        'security_deposit' => 'float',
        'advance_payment' => 'float',
        'due_day' => 'integer',
        'renewal_requested_at' => 'datetime',
        'move_out_notice_at' => 'datetime',
        'ended_at' => 'datetime',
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

    public function invoices()
    {
        return $this->hasMany(RentInvoice::class, 'contract_id')->latest('due_date');
    }
}
