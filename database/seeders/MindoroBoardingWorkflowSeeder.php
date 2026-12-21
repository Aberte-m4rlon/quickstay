<?php

namespace Database\Seeders;

use App\Models\Amenity;
use App\Models\AppNotification;
use App\Models\AuditLog;
use App\Models\Bedspace;
use App\Models\BillingSetting;
use App\Models\Conversation;
use App\Models\DepositLedger;
use App\Models\Expense;
use App\Models\HouseRule;
use App\Models\InvoiceItem;
use App\Models\Location;
use App\Models\MaintenanceRequest;
use App\Models\Message;
use App\Models\OwnerVerification;
use App\Models\Payment;
use App\Models\PaymentAllocation;
use App\Models\PaymentEvent;
use App\Models\Property;
use App\Models\PropertyImage;
use App\Models\RentalApplication;
use App\Models\RentalContract;
use App\Models\RentInvoice;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\SupportTicket;
use App\Models\TenantRecord;
use App\Models\User;
use App\Models\VerificationDocument;
use Illuminate\Database\Seeder;

class MindoroBoardingWorkflowSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@example.com')->first();
        $marco = User::where('email', 'owner@example.com')->first();
        $claire = User::where('email', 'claire.owner@example.com')->first();
        $rafael = User::where('email', 'rafael.owner@example.com')->first();
        $elena = User::where('email', 'owner.occidental@quickstay.ph')->first();

        $sophia = User::where('email', 'renter@example.com')->first();
        $miguel = User::where('email', 'miguel.renter@example.com')->first();
        $camille = User::where('email', 'camille.renter@example.com')->first();
        $joshua = User::where('email', 'joshua.renter@example.com')->first();

        if (!$marco || !$sophia) {
            return;
        }

        // 1. Seed Occidental Mindoro Boarding Houses for true Mindoro-wide coverage
        if ($elena) {
            $occHouses = [
                [
                    'title' => 'OMSC San Jose Horizon Boarding House',
                    'property_type' => 'Dormitory',
                    'province' => 'Occidental Mindoro',
                    'city' => 'San Jose',
                    'barangay' => 'Pag-Asa',
                    'address' => 'Rizal St., Brgy. Pag-Asa, San Jose, Occidental Mindoro',
                    'price' => 2600,
                    'capacity' => 16,
                    'available_rooms' => 6,
                    'latitude' => 12.3548,
                    'longitude' => 121.0691,
                    'amenities' => ['Wi-Fi', 'Water Included', 'Laundry Area', 'Study Area', 'CCTV Security', 'Furnished'],
                    'rules' => '10:30 PM gate curfew. Quiet study hours start 9:00 PM. Visitors until 7:00 PM at lobby only.',
                    'curfew_time' => '10:30 PM',
                    'visitor_policy' => 'Lobby visitors allowed 8:00 AM - 7:00 PM with guard logbook.',
                    'quiet_hours' => '9:00 PM - 6:00 AM',
                    'gender_policy' => 'Ladies Only',
                    'advance_months' => 1,
                    'deposit_amount' => 2600,
                    'electricity_policy' => 'Sub-metered per room (Shared)',
                    'water_policy' => 'Included in monthly rent',
                    'utilities_policy' => 'Water included; room electricity divided evenly by sub-meter reading.',
                    'status' => 'available',
                    'publication_status' => 'published',
                    'is_verified' => true,
                    'is_featured' => true,
                    'furnished' => true,
                    'has_wifi' => true,
                    'has_ac' => false,
                    'electricity_included' => false,
                    'water_included' => true,
                    'image_url' => '/images/properties/dorm-taft.jpg',
                    'description' => 'Clean ladies boarding house two blocks from Occidental Mindoro State College (OMSC) San Jose main campus with guarded gate, study tables, and reliable fiber Wi-Fi.',
                ],
                [
                    'title' => 'Mamburao Capitol Bay Boarding Residence',
                    'property_type' => 'Private Room',
                    'province' => 'Occidental Mindoro',
                    'city' => 'Mamburao',
                    'barangay' => 'Payompon',
                    'address' => 'Capitol Road, Brgy. Payompon, Mamburao, Occidental Mindoro',
                    'price' => 4500,
                    'capacity' => 8,
                    'available_rooms' => 3,
                    'latitude' => 13.2255,
                    'longitude' => 120.5982,
                    'amenities' => ['Wi-Fi', 'Air Conditioning', 'Water Included', 'Electricity Included', 'Private Bath', 'Furnished', 'Parking'],
                    'rules' => '11:00 PM quiet hours. No indoor smoking. Cooking permitted in common kitchen.',
                    'curfew_time' => 'Flexible (Keycard Access)',
                    'visitor_policy' => 'Day visitors allowed 8:00 AM - 8:00 PM.',
                    'quiet_hours' => '10:00 PM - 6:00 AM',
                    'gender_policy' => 'Co-ed / Mixed',
                    'advance_months' => 1,
                    'deposit_amount' => 4500,
                    'electricity_policy' => 'Included (with standard AC cap)',
                    'water_policy' => 'Included in monthly rent',
                    'utilities_policy' => 'Water and basic electricity included.',
                    'status' => 'available',
                    'publication_status' => 'published',
                    'is_verified' => true,
                    'is_featured' => false,
                    'furnished' => true,
                    'has_wifi' => true,
                    'has_ac' => true,
                    'electricity_included' => true,
                    'water_included' => true,
                    'image_url' => '/images/properties/studio-bgc.jpg',
                    'description' => 'Quiet private and semi-private boarding rooms designed for Capitol employees, medical interns, and reviewees in Mamburao.',
                ],
                [
                    'title' => 'Sablayan Eco-Port Bedspace & Rooms',
                    'property_type' => 'Bedspace',
                    'province' => 'Occidental Mindoro',
                    'city' => 'Sablayan',
                    'barangay' => 'Poblacion (Lumangbayan)',
                    'address' => 'Quezon St., Brgy. Poblacion, Sablayan, Occidental Mindoro',
                    'price' => 2200,
                    'capacity' => 10,
                    'available_rooms' => 4,
                    'latitude' => 12.8351,
                    'longitude' => 120.7740,
                    'amenities' => ['Wi-Fi', 'Water Included', 'Shared Kitchen', 'Laundry Area', 'Drinking Water'],
                    'rules' => 'Respect shared bedspace lockers and keep bunk areas tidy.',
                    'curfew_time' => '10:30 PM',
                    'visitor_policy' => 'Main porch only until 7:00 PM.',
                    'quiet_hours' => '9:30 PM - 5:30 AM',
                    'gender_policy' => 'Co-ed / Mixed',
                    'advance_months' => 1,
                    'deposit_amount' => 2200,
                    'electricity_policy' => 'Flat +P250/month share',
                    'water_policy' => 'Included in monthly rent',
                    'utilities_policy' => 'Water & filtered drinking water free; shared flat power contribution.',
                    'status' => 'available',
                    'publication_status' => 'published',
                    'is_verified' => true,
                    'is_featured' => false,
                    'furnished' => true,
                    'has_wifi' => true,
                    'has_ac' => false,
                    'electricity_included' => false,
                    'water_included' => true,
                    'image_url' => '/images/properties/coliving-makati.jpg',
                    'description' => 'Budget-friendly bunk bedspaces and twin boarding rooms walking distance to Sablayan Public Market and municipal hall.',
                ],
            ];

            foreach ($occHouses as $h) {
                $prop = Property::firstOrCreate(
                    ['title' => $h['title'], 'owner_id' => $elena->id],
                    array_merge($h, ['owner_id' => $elena->id, 'approved_at' => now(), 'approved_by' => $admin?->id])
                );
                PropertyImage::firstOrCreate([
                    'property_id' => $prop->id,
                    'path' => $h['image_url'],
                ]);
            }
        }

        // 2. Sync Location links, Amenities pivot, House Rules, Rooms & Bedspaces across ALL Boarding Houses
        $amenitiesByName = Amenity::all()->keyBy('name');
        $allProperties = Property::with('owner')->orderBy('id')->get();

        foreach ($allProperties as $index => $prop) {
            // Link location record
            $prov = $prop->province ?: 'Oriental Mindoro';
            $muni = $prop->city ?: 'Calapan City';
            $brgy = $prop->barangay ?: 'Poblacion';
            $loc = Location::firstOrCreate(
                ['province' => $prov, 'municipality' => $muni, 'barangay' => $brgy],
                ['street_address' => $prop->address, 'latitude' => $prop->latitude, 'longitude' => $prop->longitude]
            );

            $updates = ['location_id' => $loc->id];
            if ($prop->is_verified && $prop->publication_status !== 'published') {
                $updates['publication_status'] = 'published';
                $updates['approved_at'] = $prop->approved_at ?? now();
                $updates['approved_by'] = $prop->approved_by ?? $admin?->id;
            }
            if (!$prop->visitor_policy) {
                $updates['visitor_policy'] = 'Registered day visitors allowed 8:00 AM - 7:30 PM at common lobby.';
            }
            if (!$prop->quiet_hours) {
                $updates['quiet_hours'] = '10:00 PM - 6:00 AM';
            }
            $prop->update($updates);

            // Sync amenities pivot
            $propAm = is_array($prop->amenities) ? $prop->amenities : [];
            $amenityIds = [];
            foreach ($propAm as $name) {
                if ($amenitiesByName->has($name)) {
                    $amenityIds[] = $amenitiesByName->get($name)->id;
                }
            }
            if ($amenityIds !== []) {
                $prop->houseAmenities()->syncWithoutDetaching($amenityIds);
            }

            // House rules records
            if ($prop->houseRulesList()->count() === 0) {
                HouseRule::create([
                    'property_id' => $prop->id,
                    'category' => 'curfew',
                    'title' => 'Gate Curfew Schedule',
                    'description' => ($prop->curfew_time ?: '10:30 PM') . ' main gate lockup; coordinate late duty in advance.',
                    'sort_order' => 1,
                ]);
                HouseRule::create([
                    'property_id' => $prop->id,
                    'category' => 'visitor',
                    'title' => 'Visitor Policy',
                    'description' => $prop->visitor_policy ?: 'Visitors welcome in common lounge 8:00 AM - 7:30 PM.',
                    'sort_order' => 2,
                ]);
                HouseRule::create([
                    'property_id' => $prop->id,
                    'category' => 'quiet_hours',
                    'title' => 'Study & Quiet Hours',
                    'description' => ($prop->quiet_hours ?: '10:00 PM - 6:00 AM') . ' for uninterrupted student rest and review.',
                    'sort_order' => 3,
                ]);
            }

            // Create structured Rooms & Bedspaces if empty
            if ($prop->rooms()->count() === 0) {
                $baseRate = max(1800, (float) $prop->price);
                $deposit = (float) ($prop->deposit_amount ?: $baseRate);

                $room1 = Room::create([
                    'property_id' => $prop->id,
                    'room_number' => 'Room 101',
                    'room_type' => 'private_room',
                    'capacity' => 1,
                    'monthly_rate' => round($baseRate * 1.25, 2),
                    'deposit_amount' => round($deposit * 1.25, 2),
                    'advance_amount' => round($baseRate * 1.25, 2),
                    'status' => 'available',
                    'floor_label' => 'Ground Floor',
                    'description' => 'Solo private room with study desk, wardrobe cabinet, and electric fan/window screen.',
                ]);
                Bedspace::create([
                    'room_id' => $room1->id,
                    'property_id' => $prop->id,
                    'bed_code' => 'Private Unit 101-A',
                    'monthly_rate' => $room1->monthly_rate,
                    'status' => 'available',
                ]);

                $room2 = Room::create([
                    'property_id' => $prop->id,
                    'room_number' => 'Room 102',
                    'room_type' => 'shared_room',
                    'capacity' => 4,
                    'monthly_rate' => $baseRate,
                    'deposit_amount' => $deposit,
                    'advance_amount' => $baseRate,
                    'status' => 'available',
                    'floor_label' => 'Second Floor',
                    'description' => 'Well-ventilated 4-bed boarding room with individual steel lockers and outlets.',
                ]);
                foreach (['Bed A', 'Bed B', 'Bed C', 'Bed D'] as $bedCode) {
                    Bedspace::create([
                        'room_id' => $room2->id,
                        'property_id' => $prop->id,
                        'bed_code' => $bedCode,
                        'monthly_rate' => $baseRate,
                        'status' => 'available',
                    ]);
                }

                $room3 = Room::create([
                    'property_id' => $prop->id,
                    'room_number' => 'Room 201',
                    'room_type' => 'bedspace_room',
                    'capacity' => 2,
                    'monthly_rate' => round($baseRate * 1.1, 2),
                    'deposit_amount' => $deposit,
                    'advance_amount' => round($baseRate * 1.1, 2),
                    'status' => 'available',
                    'floor_label' => 'Second Floor',
                    'description' => 'Twin-sharing room ideal for classmates or co-workers.',
                ]);
                foreach (['Bed 201-A', 'Bed 201-B'] as $bedCode) {
                    Bedspace::create([
                        'room_id' => $room3->id,
                        'property_id' => $prop->id,
                        'bed_code' => $bedCode,
                        'monthly_rate' => $room3->monthly_rate,
                        'status' => 'available',
                    ]);
                }
            }
        }

        // 3. Seed Owner Verification & Documents
        foreach (array_filter([$marco, $claire, $elena, $rafael]) as $ownerUser) {
            $status = $ownerUser->is_verified ? 'approved' : 'pending';
            $verification = OwnerVerification::firstOrCreate(
                ['user_id' => $ownerUser->id],
                [
                    'business_name' => $ownerUser->name . ' Boarding Residences',
                    'business_address' => $ownerUser->address ?: 'Calapan City, Oriental Mindoro',
                    'government_id_type' => 'UMID / PhilSys National ID',
                    'government_id_number' => 'OM-' . str_pad((string) $ownerUser->id, 5, '0', STR_PAD_LEFT),
                    'status' => $status,
                    'reviewed_by' => $ownerUser->is_verified ? $admin?->id : null,
                    'reviewed_at' => $ownerUser->is_verified ? now()->subDays(12) : null,
                    'notes' => $ownerUser->is_verified ? 'Identity & boarding address confirmed.' : 'Awaiting admin inspection.',
                ]
            );

            VerificationDocument::firstOrCreate(
                ['owner_verification_id' => $verification->id, 'document_type' => 'government_id'],
                [
                    'user_id' => $ownerUser->id,
                    'file_path' => '/images/hero-luxury-stay.png',
                    'original_name' => 'owner_gov_id.png',
                    'status' => $status,
                ]
            );
        }

        // 4. Seed Live Active Rental Lifecycle (only if no contracts exist yet)
        if (RentalContract::count() === 0) {
            $firstHouse = Property::where('owner_id', $marco->id)->where('is_verified', true)->orderBy('id')->first();
            $secondHouse = Property::where('owner_id', $claire?->id)->where('is_verified', true)->orderBy('id')->first() ?? $firstHouse;

            if ($firstHouse) {
                $room2 = $firstHouse->rooms()->where('room_number', 'Room 102')->first() ?? $firstHouse->rooms()->first();
                $bedA = $room2?->bedspaces()->where('bed_code', 'Bed A')->first();
                $bedB = $room2?->bedspaces()->where('bed_code', 'Bed B')->first();
                $bedC = $room2?->bedspaces()->where('bed_code', 'Bed C')->first();

                // Active tenant #1: Sophia -> Bed A (Approved App -> Contract -> Invoices -> Paid + Unpaid)
                if ($room2 && $bedA) {
                    $app1 = RentalApplication::create([
                        'application_number' => 'APP-' . date('Ym') . '-0001',
                        'property_id' => $firstHouse->id,
                        'room_id' => $room2->id,
                        'bedspace_id' => $bedA->id,
                        'tenant_id' => $sophia->id,
                        'requested_move_in' => now()->subMonth()->startOfMonth(),
                        'duration_months' => 10,
                        'occupants_count' => 1,
                        'applicant_phone' => $sophia->phone ?: '+63 917 310 1122',
                        'emergency_contact' => 'Mrs. Elena Mendoza (+63 917 889 4401)',
                        'occupation_or_school' => 'BS Accountancy Student — DWCC Calapan',
                        'message' => 'Looking for a quiet scholar bedspace close to DWCC for the full school year.',
                        'status' => 'converted',
                        'decision_reason' => 'Approved for Room 102 Bed A. Security deposit confirmed.',
                        'reviewed_by' => $marco->id,
                        'reviewed_at' => now()->subMonths(2),
                    ]);

                    BillingSetting::firstOrCreate(
                        ['owner_id' => $marco->id, 'property_id' => null],
                        [
                            'billing_day' => 1,
                            'due_day' => 5,
                            'grace_period_days' => 3,
                            'late_fee_enabled' => false,
                            'late_fee_type' => 'fixed',
                            'late_fee_value' => 150,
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
                            'gcash_number' => '+63 917 555 0101',
                            'gcash_name' => 'Marco Santos',
                            'payment_instructions' => 'Send monthly rent via GCash (+63 917 555 0101 - Marco Santos) or pay cash at caretaker desk. Always upload your receipt screenshot in QuickStay Tenant Portal.',
                        ]
                    );

                    $tenantRec = TenantRecord::create([
                        'tenant_code' => 'TNT-' . date('Y') . '-0001',
                        'user_id' => $sophia->id,
                        'property_id' => $firstHouse->id,
                        'owner_id' => $marco->id,
                        'room_id' => $room2->id,
                        'bedspace_id' => $bedA->id,
                        'status' => 'active',
                        'monthly_rent' => $bedA->monthly_rate,
                        'security_deposit' => $bedA->monthly_rate,
                        'advance_payment' => $bedA->monthly_rate,
                        'advance_balance' => $bedA->monthly_rate,
                        'due_day' => 5,
                        'move_in_date' => now()->subMonth()->startOfMonth(),
                        'expected_move_out_date' => now()->addMonths(9)->endOfMonth(),
                        'emergency_contact' => 'Mrs. Elena Mendoza (+63 917 889 4401)',
                        'emergency_contact_name' => 'Mrs. Elena Mendoza',
                        'emergency_contact_phone' => '+63 917 889 4401',
                        'school_or_workplace' => 'Divine Word College of Calapan',
                        'notes' => 'Prompt payer, keeps study corner neat.',
                    ]);

                    $contract = RentalContract::create([
                        'contract_number' => 'CTR-' . date('Y') . '-0001',
                        'property_id' => $firstHouse->id,
                        'room_id' => $room2->id,
                        'bedspace_id' => $bedA->id,
                        'tenant_user_id' => $sophia->id,
                        'owner_id' => $marco->id,
                        'tenant_record_id' => $tenantRec->id,
                        'application_id' => $app1->id,
                        'start_date' => now()->subMonth()->startOfMonth(),
                        'end_date' => now()->addMonths(9)->endOfMonth(),
                        'monthly_rent' => $bedA->monthly_rate,
                        'security_deposit' => $bedA->monthly_rate,
                        'advance_payment' => $bedA->monthly_rate,
                        'due_day' => 5,
                        'billing_frequency' => 'monthly',
                        'late_fee_permitted' => false,
                        'utilities_terms' => $firstHouse->utilities_policy ?: 'Water included; shared electric sub-meter billed monthly.',
                        'house_rules_snapshot' => $firstHouse->rules,
                        'status' => 'active',
                        'signed_at' => now()->subMonths(2),
                    ]);

                    DepositLedger::create([
                        'contract_id' => $contract->id,
                        'tenant_record_id' => $tenantRec->id,
                        'tenant_user_id' => $sophia->id,
                        'owner_id' => $marco->id,
                        'property_id' => $firstHouse->id,
                        'entry_type' => 'security_deposit_held',
                        'amount' => $bedA->monthly_rate,
                        'description' => 'Move-in security deposit held for ' . $contract->contract_number,
                        'recorded_by' => $marco->id,
                    ]);
                    DepositLedger::create([
                        'contract_id' => $contract->id,
                        'tenant_record_id' => $tenantRec->id,
                        'tenant_user_id' => $sophia->id,
                        'owner_id' => $marco->id,
                        'property_id' => $firstHouse->id,
                        'entry_type' => 'advance_received',
                        'amount' => $bedA->monthly_rate,
                        'description' => 'Initial 1-month advance payment recorded for ' . $contract->contract_number,
                        'recorded_by' => $marco->id,
                    ]);

                    $bedA->update([
                        'status' => 'occupied',
                        'active_tenant_id' => $sophia->id,
                        'occupied_at' => now()->subMonth()->startOfMonth(),
                    ]);

                    // Last month Paid invoice + Payment + Allocation + Event
                    $prevMonth = now()->subMonth();
                    $prevTotal = $bedA->monthly_rate + 320;
                    $paidInvoice = RentInvoice::create([
                        'invoice_number' => 'INV-' . $prevMonth->format('Ym') . '-0001',
                        'contract_id' => $contract->id,
                        'tenant_record_id' => $tenantRec->id,
                        'property_id' => $firstHouse->id,
                        'room_id' => $room2->id,
                        'bedspace_id' => $bedA->id,
                        'tenant_user_id' => $sophia->id,
                        'owner_id' => $marco->id,
                        'billing_period' => $prevMonth->format('F Y'),
                        'billing_period_start' => $prevMonth->copy()->startOfMonth()->toDateString(),
                        'billing_period_end' => $prevMonth->copy()->endOfMonth()->toDateString(),
                        'billing_month' => (int) $prevMonth->format('n'),
                        'billing_year' => (int) $prevMonth->format('Y'),
                        'due_date' => $prevMonth->copy()->day(5),
                        'previous_balance' => 0,
                        'rent_amount' => $bedA->monthly_rate,
                        'electricity_charge' => 320,
                        'water_charge' => 0,
                        'wifi_charge' => 0,
                        'utilities_amount' => 320,
                        'other_charges' => 0,
                        'credits_amount' => 0,
                        'late_fee' => 0,
                        'subtotal' => $prevTotal,
                        'total_amount' => $prevTotal,
                        'paid_amount' => $prevTotal,
                        'remaining_balance' => 0,
                        'status' => 'paid',
                        'issued_at' => $prevMonth->copy()->startOfMonth(),
                        'notes' => 'Monthly rent + shared electric sub-meter',
                    ]);

                    InvoiceItem::create(['invoice_id' => $paidInvoice->id, 'category' => 'rent', 'description' => 'Monthly Room / Bedspace Rent (' . $prevMonth->format('F Y') . ')', 'quantity' => 1, 'unit_price' => $bedA->monthly_rate, 'amount' => $bedA->monthly_rate, 'is_recurring' => true]);
                    InvoiceItem::create(['invoice_id' => $paidInvoice->id, 'category' => 'electricity', 'description' => 'Shared Electric Sub-Meter Charge', 'quantity' => 1, 'unit_price' => 320, 'amount' => 320, 'is_recurring' => false]);

                    $payment = Payment::create([
                        'receipt_number' => 'RCPT-' . $prevMonth->format('Ym') . '-0001',
                        'invoice_id' => $paidInvoice->id,
                        'contract_id' => $contract->id,
                        'tenant_record_id' => $tenantRec->id,
                        'tenant_user_id' => $sophia->id,
                        'owner_id' => $marco->id,
                        'property_id' => $firstHouse->id,
                        'amount' => $paidInvoice->total_amount,
                        'allocated_amount' => $paidInvoice->total_amount,
                        'method' => 'gcash',
                        'payment_type' => 'monthly_rent',
                        'reference_number' => 'GC-8941220193',
                        'status' => 'verified',
                        'is_manual' => false,
                        'paid_at' => $prevMonth->copy()->day(4),
                        'verified_by' => $marco->id,
                        'verified_at' => $prevMonth->copy()->day(4),
                        'recorded_by' => $sophia->id,
                        'notes' => 'Verified via owner GCash screenshot',
                    ]);

                    PaymentAllocation::create([
                        'payment_id' => $payment->id,
                        'invoice_id' => $paidInvoice->id,
                        'allocated_amount' => $paidInvoice->total_amount,
                        'notes' => 'Full settlement of previous month rent invoice',
                    ]);

                    PaymentEvent::create([
                        'payment_id' => $payment->id,
                        'event_type' => 'verified',
                        'actor_id' => $marco->id,
                        'payload' => ['receipt_number' => $payment->receipt_number, 'amount' => $payment->amount],
                        'notes' => 'Owner confirmed receipt of GCash transfer.',
                    ]);

                    // Current month Overdue/Unpaid invoice so Sophia can pay or owner collect
                    $dueDate = now()->day(5);
                    $currTotal = $bedA->monthly_rate + 340;
                    $currInvoice = RentInvoice::create([
                        'invoice_number' => 'INV-' . now()->format('Ym') . '-0002',
                        'contract_id' => $contract->id,
                        'tenant_record_id' => $tenantRec->id,
                        'property_id' => $firstHouse->id,
                        'room_id' => $room2->id,
                        'bedspace_id' => $bedA->id,
                        'tenant_user_id' => $sophia->id,
                        'owner_id' => $marco->id,
                        'billing_period' => now()->format('F Y'),
                        'billing_period_start' => now()->startOfMonth()->toDateString(),
                        'billing_period_end' => now()->endOfMonth()->toDateString(),
                        'billing_month' => (int) now()->format('n'),
                        'billing_year' => (int) now()->format('Y'),
                        'due_date' => $dueDate,
                        'previous_balance' => 0,
                        'rent_amount' => $bedA->monthly_rate,
                        'electricity_charge' => 340,
                        'water_charge' => 0,
                        'wifi_charge' => 0,
                        'utilities_amount' => 340,
                        'other_charges' => 0,
                        'credits_amount' => 0,
                        'late_fee' => 0,
                        'subtotal' => $currTotal,
                        'total_amount' => $currTotal,
                        'paid_amount' => 0,
                        'remaining_balance' => $currTotal,
                        'status' => $dueDate->isPast() ? 'overdue' : 'unpaid',
                        'is_auto_generated' => true,
                        'issued_at' => now()->startOfMonth(),
                        'notes' => 'Current monthly rent billing',
                    ]);

                    InvoiceItem::create(['invoice_id' => $currInvoice->id, 'category' => 'rent', 'description' => 'Monthly Room / Bedspace Rent (' . now()->format('F Y') . ')', 'quantity' => 1, 'unit_price' => $bedA->monthly_rate, 'amount' => $bedA->monthly_rate, 'is_recurring' => true]);
                    InvoiceItem::create(['invoice_id' => $currInvoice->id, 'category' => 'electricity', 'description' => 'Shared Electric Sub-Meter Charge', 'quantity' => 1, 'unit_price' => 340, 'amount' => 340, 'is_recurring' => false]);
                }

                // Confirmed reservation for Miguel on Bed B
                if ($miguel && $room2 && $bedB) {
                    $appMig = RentalApplication::create([
                        'application_number' => 'APP-' . date('Ym') . '-0002',
                        'property_id' => $firstHouse->id,
                        'room_id' => $room2->id,
                        'bedspace_id' => $bedB->id,
                        'tenant_id' => $miguel->id,
                        'requested_move_in' => now()->addDays(5),
                        'duration_months' => 6,
                        'occupants_count' => 1,
                        'applicant_phone' => '+63 918 441 7822',
                        'occupation_or_school' => 'IT Support Engineer — Calapan Poblacion',
                        'message' => 'Ready to move in next week, requesting Room 102 Bed B hold.',
                        'status' => 'approved',
                        'decision_reason' => 'Approved; awaiting move-in reservation fee.',
                        'reviewed_by' => $marco->id,
                        'reviewed_at' => now()->subDay(),
                    ]);

                    Reservation::create([
                        'reservation_code' => 'RES-' . date('Ym') . '-0001',
                        'property_id' => $firstHouse->id,
                        'room_id' => $room2->id,
                        'bedspace_id' => $bedB->id,
                        'tenant_id' => $miguel->id,
                        'application_id' => $appMig->id,
                        'reserved_from' => now()->addDays(5),
                        'reserved_until' => now()->addMonths(6),
                        'expires_at' => now()->addHours(48),
                        'reservation_fee' => 1000,
                        'payment_status' => 'paid',
                        'status' => 'confirmed',
                        'confirmed_at' => now()->subDay(),
                    ]);

                    $bedB->update(['status' => 'reserved']);
                }

                // Pending application from Camille
                if ($camille && $room2 && $bedC) {
                    RentalApplication::create([
                        'application_number' => 'APP-' . date('Ym') . '-0003',
                        'property_id' => $firstHouse->id,
                        'room_id' => $room2->id,
                        'bedspace_id' => $bedC->id,
                        'tenant_id' => $camille->id,
                        'requested_move_in' => now()->addDays(10),
                        'duration_months' => 12,
                        'occupants_count' => 1,
                        'applicant_phone' => '+63 919 321 5543',
                        'occupation_or_school' => 'MinSU Calapan Education Student',
                        'message' => 'Hello Kuya Marco, can I apply for Bed C starting next Monday?',
                        'status' => 'pending',
                    ]);
                }

                // Owner expense & maintenance request
                Expense::create([
                    'property_id' => $firstHouse->id,
                    'owner_id' => $marco->id,
                    'category' => 'utilities',
                    'title' => 'ORMECO Electric & Calapan Water Utility Settlement',
                    'amount' => 4850,
                    'expense_date' => now()->subDays(3),
                    'description' => 'Monthly common hallway lighting, water pump & Wi-Fi router power.',
                ]);

                Expense::create([
                    'property_id' => $firstHouse->id,
                    'owner_id' => $marco->id,
                    'category' => 'internet',
                    'title' => 'Fiber 200Mbps Boarding House Plan',
                    'amount' => 1699,
                    'expense_date' => now()->subDays(5),
                    'description' => 'Converge/PLDT Fiber monthly subscription for tenant study lounge.',
                ]);

                MaintenanceRequest::create([
                    'property_id' => $firstHouse->id,
                    'room_id' => $room2?->id,
                    'bedspace_id' => $bedA?->id,
                    'tenant_user_id' => $sophia->id,
                    'owner_id' => $marco->id,
                    'title' => 'Desk study lamp outlet check in Room 102',
                    'description' => 'Top two-prong outlet near Bed A feels slightly loose when plugging laptop charger.',
                    'priority' => 'medium',
                    'status' => 'in_progress',
                    'cost' => 350,
                    'resolution_notes' => 'Scheduled house electrician visit on Saturday morning.',
                ]);

                // Conversation link
                $conv = Conversation::firstOrCreate([
                    'property_id' => $firstHouse->id,
                    'tenant_id' => $sophia->id,
                    'owner_id' => $marco->id,
                ], ['last_message_at' => now()]);

                Message::where('property_id', $firstHouse->id)
                    ->whereIn('user_id', [$sophia->id, $marco->id])
                    ->whereNull('conversation_id')
                    ->update(['conversation_id' => $conv->id]);

                // Notifications
                AppNotification::create([
                    'user_id' => $sophia->id,
                    'type' => 'invoice',
                    'title' => 'Monthly Rent Invoice Issued',
                    'body' => 'Your ' . now()->format('F Y') . ' rent statement for ' . $firstHouse->title . ' is ready to view.',
                    'action_url' => '/tenant/payments',
                    'is_read' => false,
                ]);
                AppNotification::create([
                    'user_id' => $marco->id,
                    'type' => 'application',
                    'title' => 'New Tenant Application Pending Review',
                    'body' => ($camille?->name ?? 'A tenant') . ' applied for Room 102 — Bed C.',
                    'action_url' => '/owner/applications',
                    'is_read' => false,
                ]);
                if ($admin) {
                    AppNotification::create([
                        'user_id' => $admin->id,
                        'type' => 'verification',
                        'title' => 'Owner Verification Waiting in Queue',
                        'body' => 'Rafael Cruz submitted host verification documents and boarding house details for approval.',
                        'action_url' => '/admin/users?role=pending_owners',
                        'is_read' => false,
                    ]);
                }

                // Support ticket + Audit log
                SupportTicket::create([
                    'ticket_number' => 'TKT-' . date('Ym') . '-0001',
                    'user_id' => $joshua?->id ?? $sophia->id,
                    'property_id' => $secondHouse?->id ?? $firstHouse->id,
                    'assigned_to' => $admin?->id,
                    'category' => 'general',
                    'subject' => 'Clarification on move-in deposit receipt format',
                    'description' => 'Would like to verify how advance & security deposit receipts appear in Tenant Billing History.',
                    'priority' => 'low',
                    'status' => 'open',
                ]);

                AuditLog::create([
                    'actor_id' => $admin?->id ?? $marco->id,
                    'actor_role' => 'admin',
                    'action' => 'platform.seeded',
                    'entity_type' => 'Property',
                    'entity_id' => $firstHouse->id,
                    'ip_address' => '127.0.0.1',
                    'metadata' => ['note' => 'Initial Mindoro boarding house workflow baseline seeded.'],
                    'created_at' => now(),
                ]);
            }
        }

        // Sync realistic partial / full bedspace occupancy for houses seeded as partial or full
        $masipit = Property::where('title', 'Masipit Campus View Ladies Boarding House')->first();
        if ($masipit && $masipit->bedspaces()->where('status', '!=', 'available')->count() === 0) {
            $masipit->bedspaces()->orderBy('id')->take(2)->update(['status' => 'occupied', 'notes' => 'Assigned resident boarder']);
        }

        $pinamalayan = Property::where('title', 'Pinamalayan Garden Shared Boarding')->first();
        if ($pinamalayan && $pinamalayan->bedspaces()->where('status', '!=', 'available')->count() === 0) {
            $pinamalayanBeds = $pinamalayan->bedspaces()->orderBy('id')->get();
            foreach ($pinamalayanBeds->take(2) as $pBed) {
                $pBed->update(['status' => 'occupied', 'notes' => 'Assigned resident boarder']);
            }
            if ($third = $pinamalayanBeds->skip(2)->first()) {
                $third->update(['status' => 'reserved', 'notes' => 'Reserved for incoming boarder']);
            }
        }

        $naujan = Property::where('title', 'Naujan Town Commons Boarding House')->first();
        if ($naujan && $naujan->bedspaces()->where('status', '!=', 'available')->count() === 0) {
            $naujan->bedspaces()->update(['status' => 'occupied', 'notes' => 'Full long-term occupancy']);
        }

        // Sync available counts accurately from bedspaces across all rooms and properties
        foreach (Property::with('rooms')->get() as $prop) {
            foreach ($prop->rooms as $rm) {
                $rm->recalculateStatus();
            }
            $prop->syncAvailabilityFromBedspaces();
        }
    }
}
