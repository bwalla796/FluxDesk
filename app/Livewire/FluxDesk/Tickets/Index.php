<?php

declare(strict_types=1);

namespace App\Livewire\FluxDesk\Tickets;

use App\Repositories\TicketRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    #[Url] public string $q = '';
    #[Url] public string $status = 'any';
    #[Url] public string $priority = 'any';
    #[Url] public string $assigned = 'any'; // me | unassigned | any
    #[Url] public string $sort = 'newest'; // newest | oldest | priority

    public int $perPage = 10;

    public function updatingQ(): void { $this->resetPage(); }
    public function updatingStatus(): void { $this->resetPage(); }
    public function updatingPriority(): void { $this->resetPage(); }
    public function updatingAssigned(): void { $this->resetPage(); }
    public function updatingSort(): void { $this->resetPage(); }

    public function render(TicketRepository $repo)
    {
        // TODO(fullstack): implement repo query and wire UI.
        /** @var LengthAwarePaginator $tickets */
        $tickets = $repo->paginateForInbox([
            'q' => $this->q,
            'status' => $this->status,
            'priority' => $this->priority,
            'assigned' => $this->assigned,
            'sort' => $this->sort,
        ], $this->perPage);

        return view('livewire.fluxdesk.tickets.index', [
            'tickets' => $tickets,
        ]);
    }
}
