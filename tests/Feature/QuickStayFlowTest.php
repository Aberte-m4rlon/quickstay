<?php

namespace Tests\Feature;

use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QuickStayFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_public_landing_displays_seeded_oriental_mindoro_boarding_houses_and_map(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('QuickStay — Verified Boarding Houses Across Mindoro');
        $response->assertSee('data-mindoro-map="explore"', false);
        $response->assertSee('Scroll Featured Boarding Houses');
        $response->assertSee('data-carousel', false);
        $response->assertSee('data-mobile-dock', false);
        $response->assertSee('qs-card-adaptive', false);
        $response->assertSee('Ibaba East Scholar');
        $response->assertSee('Masipit Campus View Ladies Boarding House');
        $response->assertSee('Calapan City');
        $response->assertSee('Guest Preview');
        $response->assertDontSee('J.P. Rizal St');
    }

    public function test_guest_stay_detail_limits_member_features_and_shows_area_map_until_login(): void
    {
        $verifiedWithMates = Property::where('title', 'Masipit Campus View Ladies Boarding House')->firstOrFail();
        $unverified = Property::where('is_verified', false)->firstOrFail();

        // Guest preview hides exact street address, co-boarder names, full reviewer names, and unverified stays
        $guestResponse = $this->get("/stays/{$verifiedWithMates->id}");
        $guestResponse->assertStatus(200);
        $guestResponse->assertSee('QuickStay');
        $guestResponse->assertSee('Guest Preview');
        $guestResponse->assertSee('data-mindoro-map="detail"', false);
        $guestResponse->assertSee('data-guest="true"', false);
        $guestResponse->assertSee('Marco S.');
        $guestResponse->assertDontSee('Gov. Infantado St');
        $guestResponse->assertDontSee('Bea Navarro');
        $guestResponse->assertDontSee('Sophia Reyes');

        $this->get("/stays/{$unverified->id}")->assertStatus(404);

        // Public auth pages include bottom mobile dock navigation
        $this->get('/login')->assertStatus(200)->assertSee('QuickStay')->assertSee('data-mobile-dock', false);
        $this->get('/register')->assertStatus(200)->assertSee('QuickStay')->assertSee('data-mobile-dock', false);

        // Protected dashboards and actions stay gated behind auth
        foreach (['/renter/dashboard', '/owner/dashboard', '/admin/dashboard', '/renter/messages'] as $protected) {
            $this->get($protected)->assertRedirect('/login');
        }
        $this->post("/properties/{$verifiedWithMates->id}/feedback", [
            'rating' => 5,
            'comment' => 'Great boarding house',
        ])->assertRedirect('/login');

        // Authenticated renter unlocks full details & exact map pin
        $renter = User::where('email', 'renter@example.com')->firstOrFail();
        $memberResponse = $this->actingAs($renter)->get("/stays/{$verifiedWithMates->id}");
        $memberResponse->assertStatus(200);
        $memberResponse->assertSee('data-mobile-dock', false);
        $memberResponse->assertSee('data-guest="false"', false);
        $memberResponse->assertSee('Gov. Infantado St, Brgy. Masipit, Calapan City, Oriental Mindoro');
        $memberResponse->assertSee('Open Google Maps');
        $memberResponse->assertSee('Marco Santos');
        $memberResponse->assertSee('Bea Navarro');
        $memberResponse->assertSee('Leave Feedback');
    }

    public function test_renter_can_browse_filter_map_inquire_and_message_owner(): void
    {
        $renter = User::where('email', 'renter@example.com')->firstOrFail();
        $property = Property::where('is_verified', true)->firstOrFail();

        $this->actingAs($renter)
            ->get('/renter/dashboard?search=Calapan')
            ->assertStatus(200)
            ->assertSee('data-mobile-dock', false)
            ->assertSee('data-mindoro-map="explore"', false)
            ->assertSee('data-saved-filter', false)
            ->assertSee('Ibaba East Scholar');

        $this->actingAs($renter)
            ->get("/renter/properties/{$property->id}")
            ->assertStatus(200)
            ->assertSee($property->title);

        $this->actingAs($renter)
            ->post("/renter/properties/{$property->id}/inquiries", [
                'message' => 'Available pa po next month?',
            ])
            ->assertRedirect();

        $this->actingAs($renter)
            ->get('/renter/messages')
            ->assertStatus(200)
            ->assertSee('data-mobile-dock', false);

        $this->actingAs($renter)
            ->get("/renter/messages/chat/{$property->id}")
            ->assertStatus(200)
            ->assertSee('data-quick-reply', false);
    }

    public function test_owner_can_access_portfolio_pin_map_create_and_messages(): void
    {
        $owner = User::where('email', 'owner@example.com')->firstOrFail();

        $this->actingAs($owner)
            ->get('/owner/dashboard')
            ->assertStatus(200)
            ->assertSee('data-mobile-dock', false)
            ->assertSee('data-filter-group', false)
            ->assertSee('Ibaba East Scholar');

        $this->actingAs($owner)
            ->get('/owner/properties/create')
            ->assertStatus(200)
            ->assertSee('data-mobile-dock', false)
            ->assertSee('data-mindoro-map="picker"', false);

        $this->actingAs($owner)
            ->post('/owner/properties', [
                'title' => 'Tawiran Student Annex Boarding House',
                'property_type' => 'Single Room',
                'city' => 'Calapan City',
                'address' => 'Brgy. Tawiran, Calapan City, Oriental Mindoro',
                'latitude' => 13.3950,
                'longitude' => 121.1680,
                'price' => 3000,
                'capacity' => 4,
                'available_rooms' => 2,
                'status' => 'available',
            ])
            ->assertRedirect('/owner/dashboard');

        $created = Property::where('title', 'Tawiran Student Annex Boarding House')->firstOrFail();
        $this->assertEqualsWithDelta(13.3950, (float) $created->latitude, 0.0001);
        $this->assertEqualsWithDelta(121.1680, (float) $created->longitude, 0.0001);

        $this->actingAs($owner)
            ->get('/owner/messages')
            ->assertStatus(200);

        $this->actingAs($owner)
            ->get('/owner/profile')
            ->assertStatus(200);
    }

    public function test_admin_can_access_all_moderation_and_telemetry_pages(): void
    {
        $admin = User::where('email', 'admin@example.com')->firstOrFail();

        foreach (['/admin/dashboard', '/admin/users', '/admin/feedbacks', '/admin/info', '/admin/profile', '/admin/settings'] as $uri) {
            $this->actingAs($admin)
                ->get($uri)
                ->assertStatus(200)
                ->assertSee('QuickStay')
                ->assertSee('data-mobile-dock', false);
        }
    }

    public function test_owner_cannot_edit_another_owners_property(): void
    {
        $marco = User::where('email', 'owner@example.com')->firstOrFail();
        $claireProp = Property::whereHas('owner', fn ($q) => $q->where('email', 'claire.owner@example.com'))->firstOrFail();

        $this->actingAs($marco)
            ->get("/owner/properties/{$claireProp->id}/edit")
            ->assertStatus(404);
    }

    public function test_renter_gets_inquire_modal_on_home_and_unverified_stays_are_gated(): void
    {
        $renter = User::where('email', 'renter@example.com')->firstOrFail();
        $unverified = Property::where('is_verified', false)->firstOrFail();

        $this->actingAs($renter)
            ->get('/')
            ->assertStatus(200)
            ->assertSee('id="inquireModal"', false);

        $this->actingAs($renter)->get("/renter/properties/{$unverified->id}")->assertStatus(404);
        $this->actingAs($renter)->get("/renter/messages/chat/{$unverified->id}")->assertStatus(404);
        $this->actingAs($renter)->post("/renter/properties/{$unverified->id}/inquiries", ['message' => 'Test'])->assertStatus(404);
        $this->actingAs($renter)->post("/properties/{$unverified->id}/feedback", ['rating' => 5, 'comment' => 'Test'])->assertStatus(404);
    }

    public function test_owner_can_reply_in_chat_from_inquiry_and_toggle_status_rooms(): void
    {
        $owner = User::where('email', 'owner@example.com')->firstOrFail();
        $freshRenter = User::factory()->create(['role' => 'renter', 'is_verified' => true]);
        $ownedProp = Property::where('owner_id', $owner->id)->firstOrFail();

        $this->actingAs($owner)
            ->get("/owner/messages?user={$freshRenter->id}")
            ->assertStatus(200)
            ->assertSee($freshRenter->name)
            ->assertSee('name="receiver_id" value="' . $freshRenter->id . '"', false);

        $this->actingAs($owner)->post("/owner/properties/{$ownedProp->id}/status", ['status' => 'full'])->assertRedirect();
        $this->assertSame(0, (int) $ownedProp->fresh()->available_rooms);

        $this->actingAs($owner)->post("/owner/properties/{$ownedProp->id}/status", ['status' => 'available'])->assertRedirect();
        $this->assertGreaterThanOrEqual(1, (int) $ownedProp->fresh()->available_rooms);
    }

    public function test_admin_cannot_unverify_self_and_all_auth_views_render_styled_cards(): void
    {
        $admin = User::where('email', 'admin@example.com')->firstOrFail();

        $this->actingAs($admin)
            ->post("/admin/users/{$admin->id}/verify")
            ->assertSessionHasErrors('user');
        $this->assertTrue($admin->fresh()->is_verified);

        auth()->logout();
        $this->get('/forgot-password')->assertStatus(200)->assertSee('qs-card', false)->assertSee('data-mobile-dock', false);
        $this->get('/reset-password/test-token-123')->assertStatus(200)->assertSee('qs-card', false)->assertSee('data-mobile-dock', false);

        $renter = User::where('email', 'renter@example.com')->firstOrFail();
        $this->actingAs($renter)->get('/confirm-password')->assertStatus(200)->assertSee('qs-card', false)->assertSee('data-mobile-dock', false);

        $unverifiedEmailUser = User::factory()->create(['email_verified_at' => null, 'role' => 'renter']);
        $this->actingAs($unverifiedEmailUser)->get('/verify-email')->assertStatus(200)->assertSee('qs-card', false)->assertSee('data-mobile-dock', false);
    }

    public function test_favorites_persist_in_database_per_user_account(): void
    {
        $sophia = User::where('email', 'renter@example.com')->firstOrFail();
        $miguel = User::where('email', 'miguel.renter@example.com')->firstOrFail();
        $stay = Property::where('is_verified', true)->firstOrFail();

        $this->actingAs($sophia)
            ->postJson("/favorites/{$stay->id}/toggle")
            ->assertOk()
            ->assertJson(['favorited' => true, 'count' => 1, 'property_id' => $stay->id]);

        $this->assertDatabaseHas('favorites', ['user_id' => $sophia->id, 'property_id' => $stay->id]);

        // Isolated per account: Miguel sees 0 saved
        $this->actingAs($miguel)
            ->get('/renter/dashboard?saved=1')
            ->assertOk()
            ->assertDontSee($stay->title);

        // Sophia sees saved stay when filtering ?saved=1
        $this->actingAs($sophia)
            ->get('/renter/dashboard?saved=1')
            ->assertOk()
            ->assertSee($stay->title);

        // Toggle off removes DB row
        $this->actingAs($sophia)
            ->postJson("/favorites/{$stay->id}/toggle")
            ->assertOk()
            ->assertJson(['favorited' => false, 'count' => 0]);

        $this->assertDatabaseMissing('favorites', ['user_id' => $sophia->id, 'property_id' => $stay->id]);
    }

    public function test_full_inquiry_lifecycle_with_move_in_details_host_approval_and_cancellation(): void
    {
        $renter = User::where('email', 'renter@example.com')->firstOrFail();
        $owner = User::where('email', 'owner@example.com')->firstOrFail();
        $stay = Property::where('owner_id', $owner->id)->where('is_verified', true)->firstOrFail();

        $moveInDate = now()->addDays(7)->toDateString();

        $this->actingAs($renter)
            ->post("/renter/properties/{$stay->id}/inquiries", [
                'message' => 'Pwede mag-ocular visit sa morning?',
                'preferred_move_in' => $moveInDate,
                'occupants' => 2,
                'contact_number' => '+63 917 000 1122',
            ])
            ->assertRedirect();

        $inquiry = \App\Models\Inquiry::where('property_id', $stay->id)
            ->where('user_id', $renter->id)
            ->latest('id')
            ->firstOrFail();

        $this->assertSame(2, $inquiry->occupants);
        $this->assertSame('+63 917 000 1122', $inquiry->contact_number);

        $this->actingAs($owner)
            ->post("/owner/inquiries/{$inquiry->id}/status", [
                'status' => 'responded',
                'decision' => 'approved',
                'host_notes' => 'Confirmed for Saturday 10:00 AM ocular visit.',
            ])
            ->assertRedirect();

        $this->assertSame('approved', $inquiry->fresh()->decision);
        $this->assertSame('responded', $inquiry->fresh()->status);
        $this->assertNotNull($inquiry->fresh()->responded_at);

        $this->actingAs($renter)
            ->get('/renter/dashboard')
            ->assertOk()
            ->assertSee('Visit Approved')
            ->assertSee('Confirmed for Saturday 10:00 AM ocular visit.');

        $this->actingAs($renter)
            ->delete("/renter/inquiries/{$inquiry->id}")
            ->assertRedirect();

        $this->assertDatabaseMissing('inquiries', ['id' => $inquiry->id]);
    }

    public function test_owner_can_upload_gallery_manage_roommates_and_admin_can_inspect_id_and_feature(): void
    {
        \Illuminate\Support\Facades\Storage::fake('public');
        $owner = User::where('email', 'owner@example.com')->firstOrFail();
        $admin = User::where('email', 'admin@example.com')->firstOrFail();

        $stay = Property::where('owner_id', $owner->id)->firstOrFail();
        $imgFile = \Illuminate\Http\UploadedFile::fake()->image('room-inside.jpg', 640, 480);

        $this->actingAs($owner)
            ->put("/owner/properties/{$stay->id}", [
                'title' => $stay->title,
                'property_type' => $stay->property_type,
                'address' => $stay->address,
                'city' => $stay->city,
                'price' => $stay->price,
                'status' => $stay->status,
                'gallery' => [$imgFile],
            ])
            ->assertRedirect();

        $addedImg = $stay->images()->latest('id')->firstOrFail();

        $this->actingAs($owner)
            ->post("/owner/properties/{$stay->id}/roommates", [
                'name' => 'Marco D. (BSA Junior)',
                'status' => 'Active',
            ])
            ->assertRedirect();

        $mate = $stay->roommates()->where('name', 'Marco D. (BSA Junior)')->firstOrFail();

        $this->actingAs($owner)
            ->delete("/owner/properties/{$stay->id}/images/{$addedImg->id}")
            ->assertRedirect();
        $this->assertDatabaseMissing('property_images', ['id' => $addedImg->id]);

        $this->actingAs($owner)
            ->delete("/owner/properties/{$stay->id}/roommates/{$mate->id}")
            ->assertRedirect();
        $this->assertDatabaseMissing('roommates', ['id' => $mate->id]);

        // Admin feature toggle & host ID inspection
        $wasFeatured = (bool) $stay->is_featured;
        $this->actingAs($admin)
            ->post("/admin/properties/{$stay->id}/feature")
            ->assertRedirect();
        $this->assertSame(!$wasFeatured, (bool) $stay->fresh()->is_featured);

        $pendingHost = User::where('email', 'rafael.owner@example.com')->firstOrFail();
        $pendingHost->update(['valid_id' => 'data:image/png;base64,' . base64_encode('PNGDATA')]);
        $this->actingAs($admin)
            ->get("/admin/users/{$pendingHost->id}/valid-id")
            ->assertOk()
            ->assertHeader('Content-Type', 'image/png');
    }

    public function test_live_chat_feed_api_and_geospatial_nearby_api_work(): void
    {
        $renter = User::where('email', 'renter@example.com')->firstOrFail();
        $owner = User::where('email', 'owner@example.com')->firstOrFail();
        $stay = Property::where('owner_id', $owner->id)->where('is_verified', true)->firstOrFail();

        $res = $this->actingAs($renter)->postJson('/renter/messages/send', [
            'property_id' => $stay->id,
            'receiver_id' => $owner->id,
            'content' => 'Live feed check from Calapan!',
        ])->assertCreated();

        $msgId = $res->json('message.id');
        $this->assertNotNull($msgId);

        $this->actingAs($owner)
            ->getJson("/owner/messages/feed?user={$renter->id}&after_id=" . ($msgId - 1))
            ->assertOk()
            ->assertJsonFragment(['content' => 'Live feed check from Calapan!']);

        $this->actingAs($renter)
            ->getJson("/renter/messages/chat/{$stay->id}/feed?after_id=" . ($msgId - 1))
            ->assertOk()
            ->assertJsonFragment(['content' => 'Live feed check from Calapan!']);

        // Nearby geospatial endpoint (around Calapan City center)
        $this->getJson('/api/properties/nearby?lat=13.4149&lng=121.1788&radius=15')
            ->assertOk()
            ->assertJsonStructure(['center', 'radius_km', 'count', 'data']);
    }

    public function test_owner_can_create_and_upload_boarding_house_with_edge_inputs(): void
    {
        \Illuminate\Support\Facades\Storage::fake('public');
        $owner = User::where('email', 'owner@example.com')->firstOrFail();

        $cover = \Illuminate\Http\UploadedFile::fake()->image('cover.jpg', 1200, 900);
        $galleryA = \Illuminate\Http\UploadedFile::fake()->image('room-a.jpg', 800, 600);
        $galleryB = \Illuminate\Http\UploadedFile::fake()->image('room-b.jpg', 800, 600);

        $this->actingAs($owner)
            ->post('/owner/properties', [
                'title' => 'Tamaraw Green Gables Boarding House',
                'property_type' => 'Single Room',
                'city' => 'Calapan City',
                'province' => 'Oriental Mindoro',
                'barangay' => '',
                'address' => 'Poblacion Rd, Calapan City',
                'latitude' => '13.41491234',
                'longitude' => '121.17884321',
                'price' => '3400',
                'capacity' => 5,
                'available_rooms' => 3,
                'status' => 'available',
                'description' => 'Quiet boarding rooms with CCTV and high-speed Wi-Fi.',
                'image' => $cover,
                'gallery' => [$galleryA, $galleryB],
            ])
            ->assertRedirect(route('owner.dashboard'));

        $created = Property::where('title', 'Tamaraw Green Gables Boarding House')->firstOrFail();
        $this->assertSame(3, $created->images()->count());
        $this->assertNotEmpty($created->location_id);

        $this->actingAs($owner)
            ->post('/owner/properties', [
                'title' => 'Puerto Galera Draft Stay',
                'property_type' => 'Bedspacer',
                'city' => 'Puerto Galera',
                'province' => 'Oriental Mindoro',
                'address' => 'Poblacion, Puerto Galera',
                'price' => '2100',
                'status' => 'available',
                'save_draft' => '1',
            ])
            ->assertRedirect(route('owner.dashboard'));

        $draft = Property::where('title', 'Puerto Galera Draft Stay')->firstOrFail();
        $this->assertSame('draft', $draft->publication_status);
    }

    public function test_owner_has_accessible_sign_out_and_both_roles_render_interactive_tools(): void
    {
        $owner = User::where('email', 'owner@example.com')->firstOrFail();
        $renter = User::where('email', 'renter@example.com')->firstOrFail();

        $ownerResp = $this->actingAs($owner)->get(route('owner.dashboard'));
        $ownerResp->assertOk();
        $ownerResp->assertSee('data-open-dialog="logoutConfirmModal"', false);
        $ownerResp->assertSee('id="ownerModulesModal"', false);
        $ownerResp->assertSee('id="quickCommandModal"', false);
        $ownerResp->assertSee('data-filter-search="owner-props"', false);
        $ownerResp->assertSee('Quick Actions');

        $this->actingAs($owner)->get(route('owner.profile.edit'))
            ->assertOk()
            ->assertSee('Session &amp; Security', false)
            ->assertSee('data-open-dialog="logoutConfirmModal"', false);

        $this->actingAs($owner)->get(route('owner.tenants.index'))
            ->assertOk()
            ->assertSee('data-filter-search="owner-tenants"', false)
            ->assertSee('data-sortable-table', false);

        $this->actingAs($renter)->get(route('tenant.dashboard'))
            ->assertOk()
            ->assertSee('Your Boarding Journey')
            ->assertSee('id="quickCommandModal"', false);

        $this->actingAs($renter)->get(route('renter.dashboard'))
            ->assertOk()
            ->assertSee('Compare Stay')
            ->assertSee('id="compareStaysModal"', false)
            ->assertSee('data-filter-search="renter-cards"', false);

        $this->actingAs($renter)->get(route('tenant.payments'))
            ->assertOk()
            ->assertSee('data-filter-search="tenant-invoices"', false)
            ->assertSee('data-sortable-table', false);
    }

    public function test_mobile_views_and_legacy_billing_redirect_render_cleanly(): void
    {
        $owner = User::where('email', 'owner@example.com')->firstOrFail();
        $renter = User::where('email', 'renter@example.com')->firstOrFail();

        $this->get(route('boarding-houses.index'))
            ->assertOk()
            ->assertSee('data-toggle-target="browseMoreFilters"', false);

        $this->actingAs($owner)->get('/owner/billing')
            ->assertRedirect('/owner/rent-collection');

        $this->actingAs($owner)->get(route('owner.rooms.index'))
            ->assertOk()
            ->assertSee('data-open-dialog="quickCommandModal"', false)
            ->assertSee('qs-pill-scroll', false);

        $this->actingAs($renter)->get(route('renter.dashboard'))
            ->assertOk()
            ->assertSee('Oriental &amp; Occidental Mindoro.', false)
            ->assertDontSee('Oriental &amp;amp; Occidental Mindoro.', false);
    }
}
