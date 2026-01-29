<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Ticket;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class TicketRepository
{
    /**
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
        $sort = 'ASC';
        if(isset($filters['sort']) && $filters['sort'] === 'priority') {
            $sort_by = 'priority';
        } else {
            $sort_by = 'created_at';
            if(isset($filters['sort']) && $filters['sort'] === 'oldest') {
                $sort = 'DESC';
            }
        }
        return Ticket::query()
        ->with('customer')
        ->withCount('messages')
        ->where(function ($query) use ($filters) {
            if(isset($filters['q']) && $filters['q'] !== '') {
                $search = $filters['q'];
                $query->where('subject', 'LIKE', "%{$search}%")
                      ->orWhereHas('customer', function ($q) use ($search) {
                          $q->where('name', 'LIKE', "%{$search}%");
                      })
                      ->orWhere('id', $search);;
            }
            if(isset($filters['status']) && $filters['status'] !== 'any') {
                $query->where('status', $filters['status']);
            }
            if(isset($filters['priority']) && $filters['priority'] !== 'any') {
                $query->where('priority', $filters['priority']);
            }
            if(isset($filters['assigned']) && $filters['assigned'] === 'me') {
                $currentUserId = auth()->id();
                $query->where('assigned_to', $currentUserId);
            }
            if(isset($filters['assigned']) && $filters['assigned'] === 'unassigned') {
                $query->whereNull('assigned_to');
            }
            if(str_contains(auth()->user()->email, 'agent')) {
                $query->where(function ($q) {
                    $q->whereNull('assigned_to')
                      ->orWhere('assigned_to', auth()->id());
                });
            }
        })
        ->orderBy($sort_by, $sort)
        ->paginate($perPage);
    }

    public function findOrFail(int $id): Ticket
    {
        return Ticket::query()->findOrFail($id);
    }
}
