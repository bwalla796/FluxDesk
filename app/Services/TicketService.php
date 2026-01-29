<?php

declare(strict_types=1);

namespace App\Services;

use App\Jobs\SendTicketSolvedEmail;
use App\Models\Ticket;
use App\Models\TicketMessage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TicketService
{
    /**
     * Add a message to a ticket.
     * TODO(fullstack): Validate input, authorize, and create message.
     */
    public function addMessage(Ticket $ticket, string $body): TicketMessage
    {
        throw new \RuntimeException('TODO(fullstack): implement addMessage');
    }

    /**
     * Assign a ticket to the current user.
     * TODO(fullstack): authorize (unassigned or admin), set assigned_to.
     */
    public function assignToMe(Ticket $ticket): Ticket
    {
        throw new \RuntimeException('TODO(fullstack): implement assignToMe');
    }

    /**
     * Change status, queue email when solved.
     * TODO(fullstack): authorize, validate transition, dispatch job idempotently.
     */
    public function setStatus(Ticket $ticket, string $status): Ticket
    {
        throw new \RuntimeException('TODO(fullstack): implement setStatus');
    }

    /**
     * Set priority.
     */
    public function setPriority(Ticket $ticket, string $priority): Ticket
    {
        throw new \RuntimeException('TODO(fullstack): implement setPriority');
    }
}
