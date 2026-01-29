<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Mail\TicketSolved;
use App\Models\OutboundEmail;
use App\Models\Ticket;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class SendTicketSolvedEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public int $ticketId)
    {
    }

    public function handle(): void
    {
        // TODO(fullstack): implement idempotency using outbound_emails.dedupe_key
        // Suggested dedupe key: "ticket_solved:" . $ticketId
        $ticket = Ticket::query()->with('customer')->findOrFail($this->ticketId);

        throw new \RuntimeException('TODO(fullstack): implement SendTicketSolvedEmail::handle');
    }
}
