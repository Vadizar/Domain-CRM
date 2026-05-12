<?php

namespace Tests\Feature;

use App\Models\Domain;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class DomainCheckCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_command_checks_due_domains_and_saves_history(): void
    {
        Http::fake(fn () => Http::response('', 204));

        $user = User::factory()->create();
        $domain = Domain::create([
            'user_id' => $user->id,
            'url' => 'https://example.com',
            'check_interval_minutes' => 15,
            'timeout_seconds' => 2,
            'check_method' => Domain::METHOD_HEAD,
            'is_active' => true,
            'next_check_at' => now()->subMinute(),
        ]);

        $this->artisan('domains:check')
            ->expectsOutputToContain('Checked 1 domain(s).')
            ->assertSuccessful();

        $this->assertDatabaseHas('domain_checks', [
            'domain_id' => $domain->id,
            'is_available' => true,
            'status_code' => 204,
        ]);

        $domain->refresh();

        $this->assertTrue($domain->last_is_available);
        $this->assertSame(204, $domain->last_status_code);
        $this->assertNotNull($domain->next_check_at);

        Http::assertSent(fn ($request) => $request->method() === Domain::METHOD_HEAD
            && $request->url() === 'https://example.com');
    }
}
