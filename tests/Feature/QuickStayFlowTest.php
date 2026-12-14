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
        $response->assertSee('MindoroStay — Verified Boarding Houses in Oriental Mindoro');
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
        $guestResponse->assertSee('MindoroStay');
        $guestResponse->assertSee('Guest Preview');
        $guestResponse->assertSee('data-mindoro-map="detail"', false);
        $guestResponse->assertSee('data-guest="true"', false);
        $guestResponse->assertSee('Marco S.');
        $guestResponse->assertDontSee('Gov. Infantado St');
        $guestResponse->assertDontSee('Bea Navarro');
        $guestResponse->assertDontSee('Sophia Reyes');

        $this->get("/stays/{$unverified->id}")->assertStatus(404);

        // Public auth pages include bottom mobile dock navigation
        $this->get('/login')->assertStatus(200)->assertSee('MindoroStay')->assertSee('data-mobile-dock', false);
        $this->get('/register')->assertStatus(200)->assertSee('MindoroStay')->assertSee('data-mobile-dock', false);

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
                ->assertSee('MindoroStay')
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
}
