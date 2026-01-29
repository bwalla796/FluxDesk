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
     */
    public function addMessage(Ticket $ticket, string $body): TicketMessage
    {
        $ticket_message = new TicketMessage();
        try {
            $this->authorize();
            if(trim($body) === '') {
                throw new \InvalidArgumentException('Message body cannot be empty');
            }

            $ticket_message->ticket_id = $ticket->id;
            $ticket_message->author_id = auth()->id();
            $ticket_message->body = $body;
            $ticket_message->save();
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }

        return $ticket_message;
    }

    /**
     * Assign a ticket to the current user.
     */
    public function assignToMe(Ticket $ticket): Ticket
    {
        try {
            $this->authorize();
            if($ticket->assigned_to !== null && auth()->user()->email !== 'admin@example.com') {
                throw new \RuntimeException('Ticket is already assigned');
            }

            $ticket->update(['assigned_to' => auth()->id()]);
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }

        return $ticket;
    }

    /**
     * Change status, queue email when solved.
     */
    public function setStatus(Ticket $ticket, string $status): Ticket
    {
        try {
            $this->authorize();
            SendTicketSolvedEmail::dispatchIf(
                $status === 'solved' && $ticket->status !== 'solved',
                $ticket->id,
            )->onQueue('emails');
     
            $ticket->update(['status' => $status]);
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
        
        return $ticket;
    }

    /**
     * Set priority.
     */
    public function setPriority(Ticket $ticket, string $priority): Ticket
    {
        try {
            $this->authorize();
            $ticket->update(['priority' => $priority]);} catch (\Exception $e) {
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
        return $ticket;
    }

    private function authorize(): void {
        if(auth()->user()->email !== 'admin@example.com' && auth()->user()->email !== 'agent@example.com') {
            throw new \RuntimeException('Unauthorized to perform this action');
        }
    }
}
