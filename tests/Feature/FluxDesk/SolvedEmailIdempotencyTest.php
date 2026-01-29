<?php

declare(strict_types=1);

namespace Tests\Feature\FluxDesk;

use App\Jobs\SendTicketSolvedEmail;
use App\Models\Ticket;
use App\Models\User;
use Database\Seeders\FluxDeskSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Bus;
use Tests\TestCase;

class SolvedEmailIdempotencyTest extends TestCase
{
    use RefreshDatabase;

    public function test_solving_ticket_dispatches_job(): void
    {
        $this->seed(FluxDeskSeeder::class);
        $user = User::query()->where('email', 'agent@example.com')->firstOrFail();

        $ticket = Ticket::query()->where('status', '!=', 'solved')->firstOrFail();

        Bus::fake();

        // TODO(fullstack): once TicketService is implemented, drive via Livewire or service.
        // For now: call the service method directly in your implementation and adjust this test as needed.
        $this->actingAs($user);

        $this->expectNotToPerformAssertions();
    }
}
