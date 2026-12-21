<?php

namespace Tests\Feature;

use App\Models\Bedspace;
use App\Models\Payment;
use App\Models\Property;
use App\Models\RentalApplication;
use App\Models\RentalContract;
use App\Models\RentInvoice;
use App\Models\Room;
use App\Models\User;
use App\Services\BillingService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AvailabilityAndPaymentIntegrityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_seeded_availability_and_room_status_transitions_work_accurately(): void
    {
        // Seeded partial and full boarding houses appear under their accurate statuses
        $ibaba = Property::where('title', "Ibaba East Scholar's Boarding House")->firstOrFail();
        $masipit = Property::where('title', 'Masipit Campus View Ladies Boarding House')->firstOrFail();
        $naujan = Property::where('title', 'Naujan Town Commons Boarding House')->firstOrFail();

        $this->assertEquals('partial', $ibaba->status);
        $this->assertEquals(5, $ibaba->available_rooms);
        $this->assertEquals(7, $ibaba->capacity);

        $this->assertEquals('partial', $masipit->status);
        $this->assertEquals('full', $naujan->status);
        $this->assertEquals(0, $naujan->available_rooms);

        // Public filters accurately distinguish partial, full, and available_only
        $this->get('/?status=partial')
            ->assertStatus(200)
            ->assertSee($ibaba->title);

        $this->get('/boarding-houses?available_only=1&city=Naujan')
            ->assertStatus(200)
            ->assertDontSee($naujan->title);

        $this->get('/stays/' . $ibaba->id)
            ->assertStatus(200)
            ->assertSee('Partial Slots')
            ->assertSee('7 boarders');

        // Owner room edit cascades maintenance status & deletes unoccupied bedspace
        $owner = User::where('email', 'owner@example.com')->firstOrFail();
        $house = Property::create([
            'owner_id' => $owner->id,
            'title' => 'Calapan Bayview Annex',
            'property_type' => 'Shared Room',
            'province' => 'Oriental Mindoro',
            'city' => 'Calapan City',
            'address' => 'Brgy. Lazareto, Calapan City, Oriental Mindoro',
            'price' => 2500,
            'capacity' => 2,
            'available_rooms' => 2,
            'status' => 'available',
            'publication_status' => 'published',
            'is_verified' => true,
        ]);

        $this->actingAs($owner)->post(route('owner.rooms.store', $house->id), [
            'room_number' => 'Room 301',
            'room_type' => 'shared_room',
            'capacity' => 3,
            'monthly_rate' => 2500,
            'deposit_amount' => 2500,
            'advance_amount' => 2500,
            'auto_create_beds' => 1,
        ])->assertRedirect();

        $room = Room::where('property_id', $house->id)->where('room_number', 'Room 301')->firstOrFail();
        $this->assertEquals(3, $room->bedspaces()->count());
        $this->assertEquals('available', $house->fresh()->status);

        // Delete 1 unoccupied bedspace -> room stays 2 beds, cannot set capacity below existing count
        $thirdBed = $room->bedspaces()->orderByDesc('id')->firstOrFail();
        $this->actingAs($owner)->delete(route('owner.bedspaces.destroy', $thirdBed->id))->assertRedirect();
        $this->assertEquals(2, $room->bedspaces()->count());
        $this->assertEquals(2, $house->fresh()->available_rooms);

        $this->actingAs($owner)->put(route('owner.rooms.update', $room->id), [
            'room_number' => 'Room 301',
            'room_type' => 'shared_room',
            'capacity' => 1,
            'monthly_rate' => 2600,
            'status' => 'available',
        ])->assertSessionHasErrors('capacity');

        // Putting room into maintenance cascades to unoccupied bedspaces & sets property to maintenance
        $this->actingAs($owner)->put(route('owner.rooms.update', $room->id), [
            'room_number' => 'Room 301',
            'room_type' => 'shared_room',
            'capacity' => 2,
            'monthly_rate' => 2600,
            'status' => 'maintenance',
            'floor_label' => '3rd Floor',
        ])->assertRedirect();

        $this->assertEquals(0, $house->fresh()->available_rooms);
        $this->assertEquals('maintenance', $house->fresh()->status);
        $this->assertEquals(2, $room->bedspaces()->where('status', 'maintenance')->count());

        // Restoring room restores unoccupied bedspaces & property availability
        $this->actingAs($owner)->put(route('owner.rooms.update', $room->id), [
            'room_number' => 'Room 301',
            'room_type' => 'shared_room',
            'capacity' => 2,
            'monthly_rate' => 2600,
            'status' => 'available',
        ])->assertRedirect();

        $this->assertEquals(2, $house->fresh()->available_rooms);
        $this->assertEquals('available', $house->fresh()->status);

        // Owner quick status toggle supports reserved and maintenance cleanly on SQLite & PostgreSQL
        $this->actingAs($owner)->post(route('owner.properties.status', $house->id), ['status' => 'reserved'])->assertRedirect();
        $this->assertEquals('reserved', $house->fresh()->status);
        $this->assertEquals(0, $house->fresh()->available_rooms);

        $this->actingAs($owner)->post(route('owner.properties.status', $house->id), ['status' => 'maintenance'])->assertRedirect();
        $this->assertEquals('maintenance', $house->fresh()->status);
    }

    public function test_room_only_approval_allocates_bedspace_and_prevents_overbooking(): void
    {
        $owner = User::where('email', 'owner@example.com')->firstOrFail();
        $tenant1 = User::where('email', 'joshua.renter@example.com')->firstOrFail();
        $tenant2 = User::where('email', 'miguel.renter@example.com')->firstOrFail();

        $house = Property::create([
            'owner_id' => $owner->id,
            'title' => 'Single-Slot Boarding Wing',
            'property_type' => 'Private Room',
            'province' => 'Oriental Mindoro',
            'city' => 'Calapan City',
            'address' => 'Brgy. Camilmil, Calapan City',
            'price' => 4200,
            'capacity' => 1,
            'available_rooms' => 1,
            'status' => 'available',
            'publication_status' => 'published',
            'is_verified' => true,
        ]);

        $this->actingAs($owner)->post(route('owner.rooms.store', $house->id), [
            'room_number' => 'Room P1',
            'room_type' => 'private_room',
            'capacity' => 1,
            'monthly_rate' => 4200,
            'auto_create_beds' => 1,
        ])->assertRedirect();

        $room = Room::where('property_id', $house->id)->firstOrFail();

        // Tenant detail page renders Select unit trigger
        $this->actingAs($tenant1)->get('/stays/' . $house->id)
            ->assertStatus(200)
            ->assertSee('qsSelectStayUnit');

        // Both apply specifying only room_id (bedspace_id = null)
        $this->actingAs($tenant1)->post(route('tenant.applications.store', $house->id), [
            'room_id' => $room->id,
            'requested_move_in' => now()->addDays(2)->toDateString(),
            'duration_months' => 6,
            'applicant_phone' => '09171110001',
        ])->assertRedirect();

        $this->actingAs($tenant2)->post(route('tenant.applications.store', $house->id), [
            'room_id' => $room->id,
            'requested_move_in' => now()->addDays(3)->toDateString(),
            'duration_months' => 6,
            'applicant_phone' => '09171110002',
        ])->assertRedirect();

        $app1 = RentalApplication::where('tenant_id', $tenant1->id)->where('room_id', $room->id)->firstOrFail();
        $app2 = RentalApplication::where('tenant_id', $tenant2->id)->where('room_id', $room->id)->firstOrFail();

        // Approving #1 auto-reserves the sole bedspace and marks property reserved
        $this->actingAs($owner)->post(route('owner.applications.review', $app1->id), ['decision' => 'approved'])->assertRedirect();
        $this->assertNotNull($app1->fresh()->bedspace_id);
        $this->assertEquals('reserved', $room->fresh()->status);
        $this->assertEquals(0, $house->fresh()->available_rooms);

        // Attempting to approve #2 for the now-reserved room fails cleanly
        $this->actingAs($owner)->post(route('owner.applications.review', $app2->id), ['decision' => 'approved'])
            ->assertSessionHasErrors('bedspace_id');
    }

    public function test_double_payment_verification_carried_forward_and_overdue_proof_integrity(): void
    {
        $owner = User::where('email', 'owner@example.com')->firstOrFail();
        $tenant = User::where('email', 'renter@example.com')->firstOrFail();
        $contract = RentalContract::where('tenant_user_id', $tenant->id)->where('status', 'active')->firstOrFail();
        $billing = app(BillingService::class);

        // Create an overdue invoice for P2,000
        $pastDue = $billing->createCustomInvoice($contract, $owner, [
            'billing_period' => Carbon::now('Asia/Manila')->subMonths(3)->format('F Y'),
            'billing_month' => (int) Carbon::now('Asia/Manila')->subMonths(3)->format('n'),
            'billing_year' => (int) Carbon::now('Asia/Manila')->subMonths(3)->format('Y'),
            'due_date' => Carbon::now('Asia/Manila')->subDays(12)->toDateString(),
            'rent_amount' => 2000,
        ]);
        $this->assertEquals('overdue', $pastDue->status);

        // Tenant submits TWO pending proofs of P1,500 (cash without reference_number + gcash)
        $this->actingAs($tenant)->post(route('tenant.invoices.pay', $pastDue->id), [
            'amount' => 1500,
            'method' => 'cash',
        ])->assertRedirect();

        // Pending cash proof must NOT mask 'overdue' status and must NOT be labeled Official Receipt
        $cashPay = Payment::where('invoice_id', $pastDue->id)->latest('id')->firstOrFail();
        $this->assertEquals('overdue', $pastDue->fresh()->status);
        $this->actingAs($tenant)->get(route('tenant.receipts.show', $cashPay->id))
            ->assertStatus(200)
            ->assertSee('Pending Owner Verification')
            ->assertDontSee('Official Rental Payment Receipt');

        $this->actingAs($tenant)->post(route('tenant.invoices.pay', $pastDue->id), [
            'amount' => 1500,
            'method' => 'gcash',
            'reference_number' => 'GCASH-DUP-2',
        ])->assertRedirect();
        $dupPay = Payment::where('invoice_id', $pastDue->id)->latest('id')->firstOrFail();

        // Owner approves first P1,500 -> remaining becomes P500, verified receipt becomes Official Receipt
        $this->actingAs($owner)->post(route('owner.payments.verify', $cashPay->id), ['action' => 'approve'])->assertRedirect();
        $this->assertEquals(500.0, $pastDue->fresh()->remainingBalance());
        $this->actingAs($tenant)->get(route('tenant.receipts.show', $cashPay->id))
            ->assertStatus(200)
            ->assertSee('Official Rental Payment Receipt');

        // Approving second P1,500 (> P500 remaining) MUST be rejected to prevent over-crediting!
        $this->actingAs($owner)->post(route('owner.payments.verify', $dupPay->id), ['action' => 'approve'])
            ->assertSessionHasErrors('status');
        $this->assertEquals(1500.0, (float) $pastDue->fresh()->paid_amount);
        $this->assertEquals('pending', $dupPay->fresh()->status);

        // Carrying balance forward blocks paying, collecting, or adding charges on the old invoice
        $future = Carbon::now('Asia/Manila')->addMonths(6);
        $billing->generateMonthlyInvoicesForOwner($owner, (int) $future->format('n'), (int) $future->format('Y'), $contract->property_id);

        $this->assertNotNull($pastDue->fresh()->carried_into_invoice_id);

        $this->actingAs($tenant)->post(route('tenant.invoices.pay', $pastDue->id), [
            'amount' => 500,
            'method' => 'cash',
        ])->assertSessionHasErrors('amount');

        $this->actingAs($owner)->post(route('owner.invoices.manual_payment', $pastDue->id), [
            'amount' => 500,
            'method' => 'cash',
        ])->assertSessionHasErrors('amount');

        $this->actingAs($owner)->post(route('owner.payments.verify', $dupPay->id), ['action' => 'approve'])
            ->assertSessionHasErrors('status');

        $this->actingAs($owner)->post(route('owner.invoices.items.store', $pastDue->id), [
            'category' => 'electricity',
            'description' => 'Late entry',
            'quantity' => 1,
            'unit_price' => 100,
        ])->assertSessionHasErrors('invoice');
    }
}
