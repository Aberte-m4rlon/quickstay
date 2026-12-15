<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentAdjustment extends Model
{
    protected $fillable = [
        'payment_id',
        'invoice_id',
        'property_id',
        'tenant_user_id',
        'owner_id',
        'adjustment_type',
        'amount',
        'reason',
        'adjusted_by',
    ];

    protected $casts = [
        'amount' => 'float',
    ];

    public function payment()
    {
        return $this->belongsTo(Payment::class);
    }

    public function invoice()
    {
        return $this->belongsTo(RentInvoice::class, 'invoice_id');
    }

    public function adjuster()
    {
        return $this->belongsTo(User::class, 'adjusted_by');
    }
}
