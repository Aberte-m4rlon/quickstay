<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TenantRecord extends Model
{
    protected $table = 'tenants';

    protected $fillable = [
        'tenant_code',
        'user_id',
        'property_id',
        'owner_id',
        'room_id',
        'bedspace_id',
        'status',
        'monthly_rent',
        'security_deposit',
        'advance_payment',
        'advance_balance',
        'due_day',
        'move_in_date',
        'move_out_date',
        'expected_move_out_date',
        'actual_move_out_date',
        'emergency_contact',
        'emergency_contact_name',
        'emergency_contact_phone',
        'school_or_workplace',
        'billing_notes',
        'notes',
    ];

    protected $casts = [
        'monthly_rent' => 'float',
        'security_deposit' => 'float',
        'advance_payment' => 'float',
        'advance_balance' => 'float',
        'due_day' => 'integer',
        'move_in_date' => 'date',
        'move_out_date' => 'date',
        'expected_move_out_date' => 'date',
        'actual_move_out_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function bedspace()
    {
        return $this->belongsTo(Bedspace::class);
    }

    public function contracts()
    {
        return $this->hasMany(RentalContract::class, 'tenant_record_id')->latest();
    }

    public function invoices()
    {
        return $this->hasMany(RentInvoice::class, 'tenant_user_id', 'user_id')
            ->where('property_id', $this->property_id)
            ->latest('due_date');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class, 'tenant_user_id', 'user_id')
            ->where('property_id', $this->property_id)
            ->latest();
    }

    public function depositLedgers()
    {
        return $this->hasMany(DepositLedger::class, 'tenant_record_id')->latest();
    }

    public function outstandingBalance(): float
    {
        return (float) RentInvoice::where('tenant_user_id', $this->user_id)
            ->where('property_id', $this->property_id)
            ->whereNull('carried_into_invoice_id')
            ->whereNotIn('status', ['paid', 'cancelled', 'refunded'])
            ->get()
            ->sum->remainingBalance();
    }
}
