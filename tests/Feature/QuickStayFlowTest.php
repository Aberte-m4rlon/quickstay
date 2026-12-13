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

    public function test_public_landing_displays_seeded_verified_properties(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Uptown Parkview Sunlit Studio');
        $response->assertSee('Salcedo Botanical Co-Living Suite');
    }

    public function test_renter_can_browse_filter_inquire_and_message_owner(): void
    {
        $renter = User::where('email', 'renter@example.com')->firstOrFail();
        $property = Property::where('is_verified', true)->firstOrFail();

        $this->actingAs($renter)
            ->get('/renter/dashboard?search=bgc')
            ->assertStatus(200)
            ->assertSee('Uptown Parkview Sunlit Studio');

        $this->actingAs($renter)
            ->get("/renter/properties/{$property->id}")
            ->assertStatus(200)
            ->assertSee($property->title);

        $this->actingAs($renter)
            ->post("/renter/properties/{$property->id}/inquiries", [
                'message' => 'Available next month?',
            ])
            ->assertRedirect();

        $this->actingAs($renter)
            ->get('/renter/messages')
            ->assertStatus(200);

        $this->actingAs($renter)
            ->get("/renter/messages/chat/{$property->id}")
            ->assertStatus(200);
    }

    public function test_owner_can_access_portfolio_create_and_messages(): void
    {
        $owner = User::where('email', 'owner@example.com')->firstOrFail();

        $this->actingAs($owner)
            ->get('/owner/dashboard')
            ->assertStatus(200)
            ->assertSee('Uptown Parkview Sunlit Studio');

        $this->actingAs($owner)
            ->get('/owner/properties/create')
            ->assertStatus(200);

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
                ->assertStatus(200);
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
}
