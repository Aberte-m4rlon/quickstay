<?php

use App\Models\BillingSetting;
use App\Models\Property;
use App\Models\RentalContract;
use App\Models\RentInvoice;
use App\Services\BillingService;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('properties') || !Schema::hasTable('bedspaces') || !Property::exists()) {
            return;
        }

        // Align seeded houses with roommates/waitlist that were initialized with all-open beds
        if (!RentalContract::whereIn('status', ['active', 'pending_renewal'])->whereHas('property', fn ($q) => $q->where('title', 'Masipit Campus View Ladies Boarding House'))->exists()) {
            $masipit = Property::where('title', 'Masipit Campus View Ladies Boarding House')->first();
            if ($masipit && $masipit->bedspaces()->where('status', '!=', 'available')->count() === 0) {
                $masipit->bedspaces()->orderBy('id')->take(2)->update(['status' => 'occupied', 'notes' => 'Assigned resident boarder']);
            }
        }

        if (!RentalContract::whereIn('status', ['active', 'pending_renewal'])->whereHas('property', fn ($q) => $q->where('title', 'Pinamalayan Garden Shared Boarding'))->exists()) {
            $pinamalayan = Property::where('title', 'Pinamalayan Garden Shared Boarding')->first();
            if ($pinamalayan && $pinamalayan->bedspaces()->where('status', '!=', 'available')->count() === 0) {
                $beds = $pinamalayan->bedspaces()->orderBy('id')->get();
                foreach ($beds->take(2) as $pBed) {
                    $pBed->update(['status' => 'occupied', 'notes' => 'Assigned resident boarder']);
                }
                if ($third = $beds->skip(2)->first()) {
                    $third->update(['status' => 'reserved', 'notes' => 'Reserved for incoming boarder']);
                }
            }
        }

        if (!RentalContract::whereIn('status', ['active', 'pending_renewal'])->whereHas('property', fn ($q) => $q->where('title', 'Naujan Town Commons Boarding House'))->exists()) {
            $naujan = Property::where('title', 'Naujan Town Commons Boarding House')->first();
            if ($naujan && $naujan->bedspaces()->where('status', '!=', 'available')->count() === 0) {
                $naujan->bedspaces()->update(['status' => 'occupied', 'notes' => 'Full long-term occupancy']);
            }
        }

        foreach (Property::with('rooms')->get() as $prop) {
            foreach ($prop->rooms as $room) {
                $room->recalculateStatus();
            }
            $prop->syncAvailabilityFromBedspaces();
        }

        // Recalculate existing non-cancelled invoices so overdue vs pending statuses are consistent
        if (Schema::hasTable('rent_invoices') && Schema::hasTable('billing_settings')) {
            $billing = app(BillingService::class);
            foreach (RentInvoice::whereNotIn('status', ['cancelled', 'refunded'])->get() as $inv) {
                $grace = (int) BillingSetting::resolveForOwner($inv->owner_id, $inv->property_id)->grace_period_days;
                $billing->recalculateInvoice($inv, $grace);
            }
        }

        Cache::forget('qs_home_public_v2');
        Cache::forget('qs_about_stats_v1');
    }

    public function down(): void
    {
        // Idempotent data sync migration.
    }
};
