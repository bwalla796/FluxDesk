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
        $ticket = Ticket::query()->with('customer')->findOrFail($this->ticketId);

        $dedupeKey = "ticket_solved:" . $ticket->id;
        if (OutboundEmail::query()->where('dedupe_key', $dedupeKey)->exists()) {
            return;
        }

        Mail::send(new TicketSolved($ticket));

        OutboundEmail::query()->create([
            'dedupe_key' => $dedupeKey,
            'to_email' => $ticket->customer->email,
            'subject' => $ticket->subject,
            'sent_at' => now(),
        ]);
    }
}
