<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Bedspace;
use App\Models\Expense;
use App\Models\MaintenanceRequest;
use App\Models\OwnerVerification;
use App\Models\Payment;
use App\Models\Permission;
use App\Models\Property;
use App\Models\RentalApplication;
use App\Models\RentalContract;
use App\Models\RentInvoice;
use App\Models\Reservation;
use App\Models\Role;
use App\Models\Room;
use App\Models\SupportTicket;
use App\Models\User;
use App\Services\BillingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class QuickStayBoardingWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_public_pages_search_filters_and_unpublished_listing_isolation(): void
    {
        foreach (['/boarding-houses', '/search', '/about', '/faq', '/contact', '/terms', '/privacy'] as $uri) {
            $this->get($uri)
                ->assertStatus(200)
                ->assertSee('QuickStay')
                ->assertSee('data-mobile-dock', false);
        }

        // Occidental Mindoro province filter returns seeded Occidental boarding house
        $this->get('/boarding-houses?province=Occidental+Mindoro&wifi=1')
            ->assertStatus(200)
            ->assertSee('San Jose');

        // Draft / pending / unverified properties must NOT appear in public search results
        $unpublished = Property::where('is_verified', false)->firstOrFail();
        $this->get('/search')
            ->assertStatus(200)
            ->assertDontSee($unpublished->title);
        $this->get('/search?q=' . urlencode($unpublished->city))
            ->assertStatus(200)
            ->assertDontSee($unpublished->title);

        // Public contact form works for guest
        $this->post('/contact', [
            'category' => 'general',
            'subject' => 'Calapan Student Inquiry',
            'contact_email' => 'student@mindoro.edu.ph',
            'description' => 'Looking for ladies boarding house near MinSU.',
        ])->assertRedirect();

        // Boarding house details expose structured rooms, bedspaces, and rental terms
        $property = Property::published()->whereHas('rooms.bedspaces')->firstOrFail();
        $room = $property->rooms()->firstOrFail();

        $this->get('/stays/' . $property->id)
            ->assertStatus(200)
            ->assertSee($room->room_number)
            ->assertSee('Rooms &amp; Bedspaces Inventory', false)
            ->assertSee('Rental Terms &amp; Boarding Policies', false);
    }

    public function test_owner_rooms_bedspaces_application_reservation_contract_and_move_out_lifecycle(): void
    {
        $owner = User::where('email', 'owner@example.com')->firstOrFail();
        $tenant = User::where('email', 'camille.renter@example.com')->firstOrFail();
        $rivalTenant = User::where('email', 'miguel.renter@example.com')->firstOrFail();

        $property = Property::where('owner_id', $owner->id)->published()->firstOrFail();

        // 1. Owner creates a new shared room with capacity 2 (auto-creates 2 bedspaces)
        $this->actingAs($owner)
            ->post(route('owner.rooms.store', $property->id), [
                'room_number' => 'Room QA-301',
                'room_type' => 'shared_room',
                'capacity' => 2,
                'monthly_rate' => 3200,
                'deposit_amount' => 3200,
                'advance_amount' => 3200,
                'floor_label' => '3rd Floor',
                'auto_create_beds' => 1,
            ])->assertRedirect();

        $room = Room::where('property_id', $property->id)->where('room_number', 'Room QA-301')->firstOrFail();
        $this->assertEquals(2, $room->bedspaces()->count());

        // Attempting to add a 3rd bedspace above capacity 2 must fail cleanly
        $this->actingAs($owner)
            ->post(route('owner.bedspaces.store', $room->id), [
                'bed_code' => 'Bed C',
                'monthly_rate' => 3200,
            ])->assertSessionHasErrors('bed_code');

        $beds = $room->bedspaces()->get();
        $bedA = $beds->first();
        $bedB = $beds->last();
        $this->assertNotEquals($bedA->id, $bedB->id);

        // 2. Tenant submits boarding application for Bed A
        $this->actingAs($tenant)
            ->post(route('tenant.applications.store', $property->id), [
                'room_id' => $room->id,
                'bedspace_id' => $bedA->id,
                'requested_move_in' => now()->addDays(5)->toDateString(),
                'duration_months' => 6,
                'occupants_count' => 1,
                'applicant_phone' => '09171234567',
                'occupation_or_school' => 'MinSU BSIT',
                'message' => 'Quiet student looking for 1 semester stay.',
            ])->assertRedirect();

        $app = RentalApplication::where('tenant_id', $tenant->id)
            ->where('bedspace_id', $bedA->id)
            ->firstOrFail();
        $this->assertEquals('pending', $app->status);

        // 3. Owner approves application -> creates pending_payment reservation & reserves bedspace
        $this->actingAs($owner)
            ->post(route('owner.applications.review', $app->id), [
                'decision' => 'approved',
                'decision_reason' => 'Documents checked cleanly.',
            ])->assertRedirect();

        $app->refresh();
        $bedA->refresh();
        $this->assertEquals('approved', $app->status);
        $this->assertEquals('reserved', $bedA->status);

        $reservation = Reservation::where('application_id', $app->id)->firstOrFail();

        // 4. Double-booking prevention: rival tenant CANNOT apply for reserved Bed A or get assigned to it
        $this->actingAs($rivalTenant)
            ->post(route('tenant.applications.store', $property->id), [
                'room_id' => $room->id,
                'bedspace_id' => $bedA->id,
                'requested_move_in' => now()->addDays(6)->toDateString(),
                'duration_months' => 6,
                'applicant_phone' => '09179998888',
            ])->assertSessionHasErrors('bedspace_id');

        $this->actingAs($owner)
            ->post(route('owner.tenants.assign'), [
                'property_id' => $property->id,
                'room_id' => $room->id,
                'bedspace_id' => $bedA->id,
                'tenant_user_id' => $rivalTenant->id,
                'start_date' => now()->toDateString(),
                'end_date' => now()->addMonths(6)->toDateString(),
                'monthly_rent' => 3200,
            ])->assertSessionHasErrors('bedspace_id');

        // 5. Owner confirms reservation, then assigns approved tenant to Bed A & activates contract
        $this->actingAs($owner)
            ->post(route('owner.reservations.confirm', $reservation->id))
            ->assertRedirect();
        $this->assertEquals('confirmed', $reservation->fresh()->status);

        $this->actingAs($owner)
            ->post(route('owner.tenants.assign'), [
                'property_id' => $property->id,
                'room_id' => $room->id,
                'bedspace_id' => $bedA->id,
                'tenant_user_id' => $tenant->id,
                'application_id' => $app->id,
                'start_date' => now()->toDateString(),
                'end_date' => now()->addMonths(6)->toDateString(),
                'monthly_rent' => 3200,
                'security_deposit' => 3200,
                'advance_payment' => 3200,
                'due_day' => 5,
            ])->assertRedirect();

        $bedA->refresh();
        $contract = RentalContract::where('tenant_user_id', $tenant->id)->where('bedspace_id', $bedA->id)->firstOrFail();
        $this->assertEquals('occupied', $bedA->status);
        $this->assertEquals($tenant->id, $bedA->active_tenant_id);
        $this->assertEquals('active', $contract->status);
        $this->assertEquals('converted', $app->fresh()->status);

        // Tenant views contract, submits renewal, then submits maintenance request
        $this->actingAs($tenant)->get(route('tenant.contract'))->assertStatus(200)->assertSee($contract->contract_number);
        $this->actingAs($tenant)->post(route('tenant.contract.renewal', $contract->id))->assertRedirect();
        $this->assertEquals('pending_renewal', $contract->fresh()->status);

        $this->actingAs($tenant)->post(route('tenant.maintenance.store'), [
            'title' => 'Ceiling fan squeaking in Room QA-301',
            'description' => 'Needs balancing or lubrication.',
            'priority' => 'medium',
        ])->assertRedirect();

        $ticket = MaintenanceRequest::where('tenant_user_id', $tenant->id)->latest()->firstOrFail();
        $this->actingAs($owner)->post(route('owner.maintenance.update', $ticket->id), [
            'status' => 'resolved',
            'cost' => 250,
            'resolution_notes' => 'Tightened bracket cleanly.',
        ])->assertRedirect();
        $this->assertEquals('resolved', $ticket->fresh()->status);

        // 6. Owner sets Bed B to maintenance, then moves out tenant from Bed A -> Bed A availability is restored!
        $this->actingAs($owner)->post(route('owner.bedspaces.status', $bedB->id), ['status' => 'maintenance'])->assertRedirect();
        $this->assertEquals('maintenance', $bedB->fresh()->status);

        $this->actingAs($owner)->post(route('owner.contracts.move_out', $contract->id), [
            'notes' => 'Completed semester cleanly.',
        ])->assertRedirect();

        $bedA->refresh();
        $this->assertEquals('available', $bedA->status);
        $this->assertNull($bedA->active_tenant_id);
        $this->assertEquals('ended', $contract->fresh()->status);
        $this->assertDatabaseHas('audit_logs', ['action' => 'rental.move_out_completed', 'entity_type' => 'RentalContract', 'entity_id' => $contract->id]);
    }

    public function test_billing_monthly_invoices_pending_proof_verification_manual_payment_and_overdue_tracking(): void
    {
        $owner = User::where('email', 'owner@example.com')->firstOrFail();
        $tenant = User::where('email', 'renter@example.com')->firstOrFail();
        $contract = RentalContract::where('owner_id', $owner->id)->where('tenant_user_id', $tenant->id)->where('status', 'active')->firstOrFail();

        // 1. Generate next month's invoice from active contract rate
        $future = now()->addMonths(2);
        $this->actingAs($owner)
            ->post(route('owner.invoices.generate'), [
                'month' => (int) $future->format('n'),
                'year' => (int) $future->format('Y'),
            ])->assertRedirect();

        $invoice = RentInvoice::where('contract_id', $contract->id)
            ->where('billing_month', (int) $future->format('n'))
            ->where('billing_year', (int) $future->format('Y'))
            ->firstOrFail();
        $this->assertEquals((float) $contract->monthly_rent, (float) $invoice->rent_amount);
        $this->assertEquals(round((float) $invoice->rent_amount + (float) $invoice->previous_balance, 2), (float) $invoice->total_amount);
        $this->assertEquals('unpaid', $invoice->status);

        // 2. Tenant submits partial payment proof -> MUST stay 'pending' & NOT auto-mark paid!
        $half = round((float) $invoice->total_amount / 2, 2);
        $this->actingAs($tenant)
            ->post(route('tenant.invoices.pay', $invoice->id), [
                'amount' => $half,
                'method' => 'gcash',
                'reference_number' => 'GCASH-99887766',
                'notes' => 'First installment',
            ])->assertRedirect();

        $payment = Payment::where('invoice_id', $invoice->id)->firstOrFail();
        $this->assertEquals('pending', $payment->status);
        $this->assertEquals(0.0, (float) $invoice->fresh()->paid_amount);
        $this->assertEquals('pending', $invoice->fresh()->status);

        // 3. Owner verifies tenant payment -> invoice updates paid_amount cleanly
        $this->actingAs($owner)
            ->post(route('owner.payments.verify', $payment->id), [
                'action' => 'approve',
                'notes' => 'Verified in GCash wallet.',
            ])->assertRedirect();

        $this->assertEquals('verified', $payment->fresh()->status);
        $this->assertEquals($half, (float) $invoice->fresh()->paid_amount);
        $this->assertEquals('partially_paid', $invoice->fresh()->status);

        // 4. Owner records manual cash payment for the remaining balance -> marks invoice paid
        $remaining = round((float) $invoice->total_amount - $half, 2);
        $this->actingAs($owner)
            ->post(route('owner.invoices.manual_payment', $invoice->id), [
                'amount' => $remaining,
                'method' => 'cash',
                'payment_type' => 'monthly_rent',
                'notes' => 'Settled in person.',
            ])->assertRedirect();

        $this->assertEquals('paid', $invoice->fresh()->status);
        $this->assertEquals(0.0, $invoice->fresh()->remainingBalance());

        // 5. Overdue detection: create past-due custom invoice and run monthly generator -> marked overdue
        $pastDue = app(BillingService::class)->createCustomInvoice($contract, $owner, [
            'billing_period' => 'Past Due Audit Check',
            'due_date' => now()->subDays(10)->toDateString(),
            'rent_amount' => 1500,
        ]);
        $this->assertEquals('overdue', $pastDue->status);

        // 6. Owner records expense and loads reports page cleanly
        $this->actingAs($owner)
            ->post(route('owner.expenses.store'), [
                'property_id' => $contract->property_id,
                'category' => 'repairs',
                'title' => 'Gate Padlock Replacement',
                'amount' => 650,
                'expense_date' => now()->toDateString(),
            ])->assertRedirect();

        $this->assertDatabaseHas('expenses', ['title' => 'Gate Padlock Replacement', 'owner_id' => $owner->id]);
        $this->actingAs($owner)->get(route('owner.expenses.index'))->assertStatus(200)->assertSee('Gate Padlock Replacement');
        $this->actingAs($owner)->get(route('owner.reports.index'))->assertStatus(200);
    }

    public function test_admin_vs_super_admin_rbac_isolation_verification_and_suspension(): void
    {
        $regularAdmin = User::where('email', 'admin@example.com')->firstOrFail();
        $superAdmin = User::where('email', 'superadmin@quickstay.ph')->firstOrFail();
        $tenant = User::where('email', 'miguel.renter@example.com')->firstOrFail();

        // All regular admin governance pages work cleanly
        foreach (['/admin/rentals', '/admin/payments', '/admin/complaints', '/admin/analytics'] as $uri) {
            $this->actingAs($regularAdmin)->get($uri)->assertStatus(200)->assertSee('QuickStay');
        }

        // Strict RBAC isolation: regular admin CANNOT access Super Admin audit logs or roles manager
        $this->actingAs($regularAdmin)->get('/admin/roles')->assertStatus(403);
        $this->actingAs($regularAdmin)->get('/admin/audit-logs')->assertStatus(403);

        // Super Admin CAN access roles, audit logs, update permissions, create an admin, and manage platform settings
        $this->actingAs($superAdmin)->get('/admin/roles')->assertStatus(200)->assertSee('Super Administrator');
        $this->actingAs($superAdmin)->get('/admin/audit-logs')->assertStatus(200)->assertSee('Audit');

        $adminRole = Role::where('slug', 'admin')->firstOrFail();
        $permIds = Permission::pluck('id')->all();
        $this->actingAs($superAdmin)
            ->post(route('admin.roles.permissions.update', $adminRole->id), [
                'permissions' => $permIds,
            ])->assertRedirect();

        // Super Admin provisions a new admin cleanly
        $this->actingAs($superAdmin)
            ->post(route('admin.admins.store'), [
                'name' => 'Mindoro Reviewer Admin',
                'email' => 'reviewer@quickstay.ph',
                'password' => 'SecretPass123!',
                'role' => 'admin',
            ])->assertRedirect();
        $this->assertDatabaseHas('users', ['email' => 'reviewer@quickstay.ph', 'role' => 'admin']);

        // Regular admin CANNOT suspend a Super Admin
        $this->actingAs($regularAdmin)
            ->post(route('admin.users.suspend', $superAdmin->id), ['reason' => 'Unauthorized check'])
            ->assertStatus(403);

        // Regular admin suspends a tenant -> next authenticated request logs them out and redirects to login
        $this->actingAs($regularAdmin)
            ->post(route('admin.users.suspend', $tenant->id), ['reason' => 'Repeated noise violation'])
            ->assertRedirect();

        $this->actingAs($tenant->fresh())
            ->get('/tenant/dashboard')
            ->assertRedirect('/login');

        // Restore tenant account -> works again cleanly
        $this->actingAs($regularAdmin)
            ->post(route('admin.users.restore', $tenant->id))
            ->assertRedirect();
        $this->actingAs($tenant->fresh())
            ->get('/tenant/dashboard')
            ->assertStatus(200);

        // Notification mark read & mark all read endpoints
        $this->actingAs($tenant)
            ->post(route('notifications.read_all'))
            ->assertRedirect();
    }

    public function test_owner_verification_upload_and_admin_approval(): void
    {
        Storage::fake('local');
        $owner = User::where('email', 'claire.owner@example.com')->firstOrFail();
        $admin = User::where('email', 'admin@example.com')->firstOrFail();

        $file = UploadedFile::fake()->image('gov-id.jpg', 400, 300);

        $this->actingAs($owner)
            ->post(route('owner.verification.submit'), [
                'document_type' => 'PRC / DTI Business Permit',
                'document_number' => 'DTI-MND-2026-881',
                'notes' => 'Attached official municipal boarding clearance.',
                'document_file' => $file,
            ])->assertRedirect();

        $verification = OwnerVerification::where('user_id', $owner->id)->latest()->firstOrFail();
        $this->actingAs($admin)
            ->post(route('admin.verifications.decision', $verification->id), [
                'decision' => 'approved',
            ])->assertRedirect();

        $this->assertEquals('approved', $verification->fresh()->status);
        $this->assertTrue((bool) $owner->fresh()->is_verified);
        $this->assertTrue(AuditLog::where('action', 'owner.verification_approved')->exists());
    }
}
