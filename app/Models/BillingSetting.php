<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BillingSetting extends Model
{
    protected $fillable = [
        'owner_id',
        'property_id',
        'billing_day',
        'due_day',
        'grace_period_days',
        'late_fee_enabled',
        'late_fee_type',
        'late_fee_value',
        'default_electricity_fee',
        'default_water_fee',
        'default_wifi_fee',
        'auto_generate_invoices',
        'auto_apply_advance',
        'send_in_app_reminders',
        'send_email_reminders',
        'reminder_days_before',
        'overdue_reminder_frequency_days',
        'reservation_expiry_hours',
        'gcash_number',
        'gcash_name',
        'maya_number',
        'bank_details',
        'payment_instructions',
    ];

    protected $casts = [
        'billing_day' => 'integer',
        'due_day' => 'integer',
        'grace_period_days' => 'integer',
        'late_fee_enabled' => 'boolean',
        'late_fee_value' => 'float',
        'default_electricity_fee' => 'float',
        'default_water_fee' => 'float',
        'default_wifi_fee' => 'float',
        'auto_generate_invoices' => 'boolean',
        'auto_apply_advance' => 'boolean',
        'send_in_app_reminders' => 'boolean',
        'send_email_reminders' => 'boolean',
        'reminder_days_before' => 'integer',
        'overdue_reminder_frequency_days' => 'integer',
        'reservation_expiry_hours' => 'integer',
    ];

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public static function resolveForOwner(int $ownerId, ?int $propertyId = null): self
    {
        if ($propertyId) {
            $specific = static::where('owner_id', $ownerId)->where('property_id', $propertyId)->first();
            if ($specific) {
                return $specific;
            }
        }

        $ownerDefault = static::where('owner_id', $ownerId)->whereNull('property_id')->first();
        if ($ownerDefault) {
            return $ownerDefault;
        }

        return new static([
            'owner_id' => $ownerId,
            'property_id' => $propertyId,
            'billing_day' => 1,
            'due_day' => 5,
            'grace_period_days' => 3,
            'late_fee_enabled' => false,
            'late_fee_type' => 'fixed',
            'late_fee_value' => 0,
            'default_electricity_fee' => 0,
            'default_water_fee' => 0,
            'default_wifi_fee' => 0,
            'auto_generate_invoices' => true,
            'auto_apply_advance' => false,
            'send_in_app_reminders' => true,
            'send_email_reminders' => true,
            'reminder_days_before' => 3,
            'overdue_reminder_frequency_days' => 3,
            'reservation_expiry_hours' => 48,
        ]);
    }
}
