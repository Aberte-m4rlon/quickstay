<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DepositLedger extends Model
{
    protected $fillable = [
        'contract_id',
        'tenant_record_id',
        'tenant_user_id',
        'owner_id',
        'property_id',
        'entry_type',
        'amount',
        'description',
        'reference_invoice_id',
        'recorded_by',
    ];

    protected $casts = [
        'amount' => 'float',
    ];

    public function contract()
    {
        return $this->belongsTo(RentalContract::class, 'contract_id');
    }

    public function tenant()
    {
        return $this->belongsTo(User::class, 'tenant_user_id');
    }

    public function recorder()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
