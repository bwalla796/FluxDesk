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

        $this->actingAs($user);

        $ticketService = new \App\Services\TicketService();
        $ticketService->setStatus($ticket, 'solved');

        Bus::assertDispatched(SendTicketSolvedEmail::class);
    }
}
