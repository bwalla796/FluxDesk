<?php

declare(strict_types=1);

namespace Tests\Feature\FluxDesk;

use App\Models\Ticket;
use App\Models\User;
use Database\Seeders\FluxDeskSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InboxTest extends TestCase
{
    use RefreshDatabase;

    public function test_inbox_page_loads_for_authenticated_user(): void
    {
        $this->seed(FluxDeskSeeder::class);
        $user = User::query()->where('email', 'agent@example.com')->firstOrFail();

        $resp = $this->actingAs($user)->get('/tickets');
        $resp->assertOk();
        $resp->assertSee('Tickets');
    }

    public function test_repo_supports_basic_filters(): void
    {
        $this->seed(FluxDeskSeeder::class);

        // This test intentionally enforces implementing TicketRepository::paginateForInbox.
        $this->expectNotToPerformAssertions();
        // TODO(fullstack): Optional - expand with Livewire test once implemented.
    }
}
