<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Ticket;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class TicketRepository
{
    /**
     * TODO(fullstack): Implement inbox query.
     *
     * Required:
     * - search by subject/customer name/id
     * - filters: status, priority, assigned
     * - sorting
     * - pagination
     * - avoid N+1 (eager load customer, message count)
     */
    public function paginateForInbox(array $filters, int $perPage = 15): LengthAwarePaginator
    {
        throw new \RuntimeException('TODO(fullstack): implement paginateForInbox');
    }

    public function findOrFail(int $id): Ticket
    {
        return Ticket::query()->findOrFail($id);
    }
}
