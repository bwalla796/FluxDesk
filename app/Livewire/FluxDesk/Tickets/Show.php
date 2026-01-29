<?php

declare(strict_types=1);

namespace App\Livewire\FluxDesk\Tickets;

use App\Models\Ticket;
use App\Repositories\TicketRepository;
use App\Services\TicketService;
use Livewire\Component;

class Show extends Component
{
    public Ticket $ticket;

    public string $messageBody = '';

    public function mount(int $ticket): void
    {
        $this->ticket = Ticket::query()->with(['customer', 'messages.author', 'tags'])->findOrFail($ticket);
    }

    public function addMessage(TicketService $svc): void
    {
        // TODO(fullstack): validate, authorize, add message, refresh.
        $svc->addMessage($this->ticket, $this->messageBody);
        $this->messageBody = '';
        $this->ticket->refresh()->load(['customer', 'messages.author', 'tags']);
        $this->dispatch('toast', type: 'success', message: 'Message added');
    }

    public function assignToMe(TicketService $svc): void
    {
        $svc->assignToMe($this->ticket);
        $this->ticket->refresh();
        $this->dispatch('toast', type: 'success', message: 'Assigned');
    }

    public function setStatus(TicketService $svc, string $status): void
    {
        $svc->setStatus($this->ticket, $status);
        $this->ticket->refresh();
        $this->dispatch('toast', type: 'success', message: 'Status updated');
    }

    public function setPriority(TicketService $svc, string $priority): void
    {
        $svc->setPriority($this->ticket, $priority);
        $this->ticket->refresh();
        $this->dispatch('toast', type: 'success', message: 'Priority updated');
    }

    public function render()
    {
        return view('livewire.fluxdesk.tickets.show');
    }
}
