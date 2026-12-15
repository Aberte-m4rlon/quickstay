<?php

namespace Tests\Feature;

use App\Models\Bedspace;
use App\Models\BillingSetting;
use App\Models\DepositLedger;
use App\Models\Expense;
use App\Models\Payment;
use App\Models\PaymentAllocation;
use App\Models\Property;
use App\Models\RentalApplication;
use App\Models\RentalContract;
use App\Models\RentInvoice;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\TenantRecord;
use App\Models\User;
use App\Services\BillingService;
use App\Services\RentalWorkflowService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class QuickStayScenariosAToHTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_scenarios_a_through_h_complete_boarding_house_accounting_and_security(): void
    {
        $ownerA = User::where('email', 'owner@example.com')->firstOrFail();
        $ownerB = User::where('email', 'claire.owner@example.com')->firstOrFail();
        $tenantA = User::where('email', 'joshua.renter@example.com')->firstOrFail();
        $tenantB = User::where('email', 'miguel.renter@example.com')->firstOrFail();

        // SCENARIO A: Owner creates boarding house, room, bedspace -> Tenant applies -> Owner approves -> Assign & Contract active
        $house = Property::create([
            'owner_id' => $ownerA->id,
            'title' => 'Calapan Pearl Boarding House',
            'property_type' => 'Shared Room',
            'province' => 'Oriental Mindoro',
            'city' => 'Calapan City',
            'barangay' => 'Ibaba East',
            'address' => 'Brgy. Ibaba East, Calapan City, Oriental Mindoro',
            'price' => 2700,
            'capacity' => 2,
            'available_rooms' => 2,
            'status' => 'available',
            'publication_status' => 'published',
            'is_verified' => true,
            'due_day_of_month' => 5,
            'electricity_included' => false,
            'water_included' => false,
        ]);

        $this->actingAs($ownerA)->post(route('owner.rooms.store', $house->id), [
            'room_number' => 'Room S-101',
            'room_type' => 'shared_room',
            'capacity' => 2,
            'monthly_rate' => 2700,
            'deposit_amount' => 2700,
            'advance_amount' => 2700,
            'auto_create_beds' => 1,
        ])->assertRedirect();

        $room = Room::where('property_id', $house->id)->where('room_number', 'Room S-101')->firstOrFail();
        $bed1 = $room->bedspaces()->orderBy('id')->firstOrFail();

        $this->actingAs($tenantA)->post(route('tenant.applications.store', $house->id), [
            'room_id' => $room->id,
            'bedspace_id' => $bed1->id,
            'requested_move_in' => now()->toDateString(),
            'duration_months' => 6,
            'applicant_phone' => '09171112222',
        ])->assertRedirect();

        $app = RentalApplication::where('tenant_id', $tenantA->id)->where('bedspace_id', $bed1->id)->firstOrFail();
        $this->actingAs($ownerA)->post(route('owner.applications.review', $app->id), ['decision' => 'approved'])->assertRedirect();
        $reservation = Reservation::where('application_id', $app->id)->firstOrFail();
        $this->actingAs($ownerA)->post(route('owner.reservations.confirm', $reservation->id))->assertRedirect();

        $this->actingAs($ownerA)->post(route('owner.tenants.assign'), [
            'property_id' => $house->id,
            'room_id' => $room->id,
            'bedspace_id' => $bed1->id,
            'tenant_user_id' => $tenantA->id,
            'application_id' => $app->id,
            'start_date' => now()->toDateString(),
            'end_date' => now()->addMonths(6)->toDateString(),
            'monthly_rent' => 2700,
            'security_deposit' => 2700,
            'advance_payment' => 2700,
            'due_day' => 5,
        ])->assertRedirect();

        $contract = RentalContract::where('tenant_user_id', $tenantA->id)->where('property_id', $house->id)->firstOrFail();
        $tenantRecord = TenantRecord::findOrFail($contract->tenant_record_id);
        $this->assertEquals('occupied', $bed1->fresh()->status);
        $this->assertEquals($tenantA->id, $bed1->fresh()->active_tenant_id);
        $this->assertEquals('active', $tenantRecord->status);
        $this->assertDatabaseHas('deposit_ledgers', [
            'contract_id' => $contract->id,
            'entry_type' => 'security_deposit_held',
            'amount' => 2700,
        ]);

        // Configure recurring utilities so Monthly Billing generates exact P3,000 total (P2,700 + P200 elec + P100 water)
        $this->actingAs($ownerA)->post(route('owner.settings.billing'), [
            'property_id' => $house->id,
            'billing_day' => 1,
            'due_day' => 25,
            'grace_period_days' => 2,
            'late_fee_enabled' => 0,
            'late_fee_type' => 'fixed',
            'late_fee_value' => 100,
            'default_electricity_fee' => 200,
            'default_water_fee' => 100,
            'default_wifi_fee' => 0,
            'auto_generate_invoices' => 1,
            'auto_apply_advance' => 0,
            'send_in_app_reminders' => 1,
            'send_email_reminders' => 0,
            'reminder_days_before' => 3,
            'overdue_reminder_frequency_days' => 3,
            'reservation_expiry_hours' => 48,
        ])->assertRedirect();

        $billing = app(BillingService::class);
        $futureM1 = Carbon::now('Asia/Manila')->addMonths(3);
        $contract->update(['due_day' => 25]);
        $billing->generateMonthlyInvoicesForOwner($ownerA, (int) $futureM1->format('n'), (int) $futureM1->format('Y'), $house->id);

        // SCENARIO B: Tenant & Owner see P3,000 invoice & due date
        $inv1 = RentInvoice::where('contract_id', $contract->id)
            ->where('billing_month', (int) $futureM1->format('n'))
            ->where('billing_year', (int) $futureM1->format('Y'))
            ->firstOrFail();

        $this->assertEquals(3000.0, (float) $inv1->total_amount);
        $this->assertEquals(3000.0, $inv1->remainingBalance());
        $this->actingAs($tenantA)->get(route('tenant.invoices.show', $inv1->id))->assertStatus(200)->assertSee('3,000.00');
        $this->actingAs($ownerA)->get(route('owner.balances.index', ['property_id' => $house->id]))->assertStatus(200)->assertSee($inv1->invoice_number);

        // Pending payment submission NEVER reduces confirmed balance!
        $this->actingAs($tenantA)->post(route('tenant.invoices.pay', $inv1->id), [
            'amount' => 1000,
            'method' => 'gcash',
            'reference_number' => 'GCASH-PARTIAL-01',
        ])->assertRedirect();
        $pendingPay = Payment::where('invoice_id', $inv1->id)->firstOrFail();
        $this->assertEquals('pending', $pendingPay->status);
        $this->assertEquals(0.0, (float) $inv1->fresh()->paid_amount);
        $this->assertEquals(3000.0, $inv1->fresh()->remainingBalance());

        // SCENARIO C: Partial Payment confirmed (owes P3,000 -> pays P1,000 -> Remaining P2,000 -> status 'partially_paid')
        $this->actingAs($ownerA)->post(route('owner.payments.verify', $pendingPay->id), ['action' => 'approve'])->assertRedirect();
        $inv1->refresh();
        $this->assertEquals(1000.0, (float) $inv1->paid_amount);
        $this->assertEquals(2000.0, $inv1->remainingBalance());
        $this->assertEquals('partially_paid', $inv1->status);
        $this->assertDatabaseHas('payment_allocations', ['payment_id' => $pendingPay->id, 'invoice_id' => $inv1->id, 'allocated_amount' => 1000]);

        // Double verification is cleanly blocked
        $this->actingAs($ownerA)->post(route('owner.payments.verify', $pendingPay->id), ['action' => 'approve'])->assertSessionHasErrors('status');

        // SCENARIO D: Full Payment (pays remaining P2,000 -> Remaining P0 -> status 'paid' + Receipt)
        $this->actingAs($ownerA)->post(route('owner.invoices.manual_payment', $inv1->id), [
            'amount' => 2000,
            'method' => 'cash',
            'notes' => 'Settled remaining balance at desk',
        ])->assertRedirect();

        $inv1->refresh();
        $this->assertEquals(3000.0, (float) $inv1->paid_amount);
        $this->assertEquals(0.0, $inv1->remainingBalance());
        $this->assertEquals('paid', $inv1->status);
        $fullReceipt = Payment::where('invoice_id', $inv1->id)->latest('id')->firstOrFail();
        $this->actingAs($ownerA)->get(route('owner.receipts.show', $fullReceipt->id))->assertStatus(200)->assertSee($fullReceipt->receipt_number);
        $this->actingAs($tenantA)->get(route('tenant.receipts.show', $fullReceipt->id))->assertStatus(200)->assertSee($fullReceipt->receipt_number);

        // SCENARIO E: Overdue detection via due date + scheduled automation
        $pastMonth = Carbon::now('Asia/Manila')->subMonths(2);
        $pastDueInv = $billing->createCustomInvoice($contract, $ownerA, [
            'billing_period' => $pastMonth->format('F Y'),
            'billing_month' => (int) $pastMonth->format('n'),
            'billing_year' => (int) $pastMonth->format('Y'),
            'due_date' => $pastMonth->copy()->day(5)->toDateString(),
            'rent_amount' => 2000,
        ]);
        $this->assertEquals('overdue', $pastDueInv->status);

        // SCENARIO F: Next Month carries forward P2,000 unpaid balance, keeps past payments, prevents duplicates
        $futureM2 = Carbon::now('Asia/Manila')->addMonths(4);
        $createdM2 = $billing->generateMonthlyInvoicesForOwner($ownerA, (int) $futureM2->format('n'), (int) $futureM2->format('Y'), $house->id);
        $this->assertEquals(1, $createdM2);

        $inv2 = RentInvoice::where('contract_id', $contract->id)
            ->where('billing_month', (int) $futureM2->format('n'))
            ->where('billing_year', (int) $futureM2->format('Y'))
            ->where('is_auto_generated', true)
            ->firstOrFail();

        $this->assertEquals(2000.0, (float) $inv2->previous_balance);
        $this->assertEquals(5000.0, (float) $inv2->total_amount); // P2,000 prev + P2,700 rent + P300 utils
        $this->assertEquals($inv2->id, $pastDueInv->fresh()->carried_into_invoice_id);
        // Tenant balance is NOT double-counted (P5,000 total, not P7,000!)
        $this->assertEquals(5000.0, $tenantRecord->fresh()->outstandingBalance());

        // Re-running monthly generator for same month creates 0 duplicate invoices
        $dupCount = $billing->generateMonthlyInvoicesForOwner($ownerA, (int) $futureM2->format('n'), (int) $futureM2->format('Y'), $house->id);
        $this->assertEquals(0, $dupCount);

        // SCENARIO G: Security & Authorization Isolation
        $this->actingAs($tenantB)->get(route('tenant.invoices.show', $inv2->id))->assertStatus(404);
        $this->actingAs($tenantB)->get(route('tenant.receipts.show', $fullReceipt->id))->assertStatus(404);
        $this->actingAs($tenantB)->post(route('tenant.invoices.pay', $inv2->id), [
            'amount' => 500,
            'method' => 'gcash',
            'reference_number' => 'HACK-01',
        ])->assertStatus(404);

        $this->actingAs($ownerB)->get(route('owner.tenants.show', $tenantRecord->id))->assertStatus(404);
        $this->actingAs($ownerB)->get(route('owner.invoices.show', $inv2->id))->assertStatus(404);
        $this->actingAs($ownerB)->get(route('owner.receipts.show', $fullReceipt->id))->assertStatus(404);
        $this->get('/api/cron/billing')->assertStatus(401);

        // SCENARIO H: Move-Out Final Settlement & Deposit Deduction
        $this->actingAs($ownerA)->post(route('owner.contracts.settle_move_out', $contract->id), [
            'move_out_date' => now()->toDateString(),
            'final_charges' => 300,
            'deposit_deductions' => 500,
            'deduction_reason' => 'Final utility bill + duplicate key fee',
            'record_refund' => 1,
            'notes' => 'Room inspected cleanly.',
        ])->assertRedirect();

        $this->assertEquals('ended', $contract->fresh()->status);
        $this->assertEquals('moved_out', $tenantRecord->fresh()->status);
        $this->assertEquals('available', $bed1->fresh()->status);
        $this->assertNull($bed1->fresh()->active_tenant_id);
        $this->assertDatabaseHas('deposit_ledgers', [
            'contract_id' => $contract->id,
            'entry_type' => 'move_out_deduction',
            'amount' => 500,
        ]);
        $this->assertDatabaseHas('deposit_ledgers', [
            'contract_id' => $contract->id,
            'entry_type' => 'deposit_refunded',
            'amount' => 2200,
        ]);

        // Owner dashboard, 7-tab pages, financial CSV/print, occupancy reports & scheduler command all return 200 / SUCCESS
        foreach ([
            route('owner.dashboard'),
            route('owner.properties.index'),
            route('owner.tenants.index'),
            route('owner.tenants.create'),
            route('owner.tenants.show', ['id' => $tenantRecord->id, 'tab' => 'overview']),
            route('owner.tenants.show', ['id' => $tenantRecord->id, 'tab' => 'contract']),
            route('owner.balances.index'),
            route('owner.billing.index'),
            route('owner.payments.history'),
            route('owner.expenses.index'),
            route('owner.maintenance.index'),
            route('owner.reports.index'),
            route('owner.reports.occupancy'),
            route('owner.notifications.index'),
            route('owner.support.index'),
            route('owner.settings'),
        ] as $ownerUri) {
            $this->actingAs($ownerA)->get($ownerUri)->assertStatus(200);
        }

        $this->artisan('quickstay:run-billing-cycle')->assertExitCode(0);
        $this->assertDatabaseHas('automation_job_logs', ['job_name' => 'daily_billing_cycle', 'status' => 'completed']);
    }

    public function test_role_parity_and_feedback_moderation_buttons_work(): void
    {
        $owner = User::factory()->create(['role' => 'owner', 'is_verified' => true]);
        $tenantRoleUser = User::factory()->create(['role' => 'tenant', 'is_verified' => true]);
        $superAdmin = User::factory()->create(['role' => 'super_admin', 'is_verified' => true]);

        $property = Property::create([
            'owner_id' => $owner->id,
            'title' => 'Victoria Boarding Quarters',
            'location' => 'Poblacion, Victoria, Oriental Mindoro',
            'address' => 'Poblacion I, Victoria, Oriental Mindoro',
            'city' => 'Victoria',
            'province' => 'Oriental Mindoro',
            'property_type' => 'Bedspacer',
            'price' => 2400,
            'capacity' => 4,
            'available_rooms' => 2,
            'is_verified' => true,
            'status' => 'available',
        ]);

        $room = \App\Models\Room::create([
            'property_id' => $property->id,
            'room_number' => 'Room V1',
            'room_type' => 'shared_room',
            'capacity' => 2,
            'monthly_rate' => 2400,
            'status' => 'available',
        ]);
        \App\Models\Bedspace::create([
            'property_id' => $property->id,
            'room_id' => $room->id,
            'bed_code' => 'Bed V1-A',
            'monthly_rate' => 2400,
            'status' => 'available',
        ]);

        // role='tenant' receives apply form, inquire form, and direct owner chat button cleanly
        $this->actingAs($tenantRoleUser)
            ->get(route('renter.properties.show', $property->id))
            ->assertStatus(200)
            ->assertSee('apply-form-panel')
            ->assertSee('Message Owner Directly')
            ->assertSee('Send Booking Inquiry');

        // role='tenant' feedback + super_admin moderation deletion
        $this->actingAs($tenantRoleUser)
            ->post(route('property.feedback.store', $property->id), [
                'rating' => 5,
                'comment' => 'Great boarding spot near MinSU.',
            ])
            ->assertRedirect();

        $fbId = \App\Models\PropertyFeedback::where('property_id', $property->id)->value('id');
        $this->assertNotNull($fbId);

        $this->actingAs($superAdmin)
            ->delete(route('property.feedback.destroy', [$property->id, $fbId]))
            ->assertRedirect();
        $this->assertNull(\App\Models\PropertyFeedback::find($fbId));

        // Legacy renter.messages.create view renders without missing route errors
        $rendered = view('renter.messages.create', ['property' => $property->load('messages')])->render();
        $this->assertStringContainsString('/renter/messages/send', $rendered);
    }
}
