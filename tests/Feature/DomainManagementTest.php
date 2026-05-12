<?php

namespace Tests\Feature;

use App\Models\Domain;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DomainManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_open_domain_dashboard(): void
    {
        $this->get(route('domains.index'))->assertRedirect(route('login'));
    }

    public function test_user_can_create_domain_with_check_settings(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('domains.store'), [
            'name' => 'Main site',
            'url' => 'example.com',
            'check_interval_minutes' => 10,
            'timeout_seconds' => 3,
            'check_method' => Domain::METHOD_HEAD,
            'is_active' => '1',
            'notify_on_failure' => '1',
        ]);

        $domain = Domain::first();

        $response->assertRedirect(route('domains.show', $domain));
        $this->assertDatabaseHas('domains', [
            'user_id' => $user->id,
            'name' => 'Main site',
            'url' => 'https://example.com',
            'check_interval_minutes' => 10,
            'timeout_seconds' => 3,
            'check_method' => Domain::METHOD_HEAD,
            'is_active' => true,
            'notify_on_failure' => true,
        ]);
    }

    public function test_user_cannot_open_another_users_domain(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $domain = Domain::create([
            'user_id' => $owner->id,
            'url' => 'https://example.com',
            'check_interval_minutes' => 5,
            'timeout_seconds' => 5,
            'check_method' => Domain::METHOD_HEAD,
            'is_active' => true,
        ]);

        $this->actingAs($otherUser)
            ->get(route('domains.show', $domain))
            ->assertNotFound();
    }
}
