<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceItem extends Model
{
    protected $fillable = [
        'invoice_id',
        'category',
        'description',
        'quantity',
        'unit_price',
        'amount',
        'is_recurring',
    ];

    protected $casts = [
        'quantity' => 'float',
        'unit_price' => 'float',
        'amount' => 'float',
        'is_recurring' => 'boolean',
    ];

    public function invoice()
    {
        return $this->belongsTo(RentInvoice::class, 'invoice_id');
    }

    public function categoryLabel(): string
    {
        return match ($this->category) {
            'rent' => 'Monthly Rent',
            'previous_balance' => 'Previous Balance Carried Forward',
            'electricity' => 'Electricity',
            'water' => 'Water',
            'wifi' => 'Internet / Wi-Fi',
            'maintenance' => 'Maintenance',
            'late_fee' => 'Late Fee',
            'discount' => 'Discount',
            'advance_credit' => 'Advance Applied',
            default => 'Other Charge',
        };
    }
}
