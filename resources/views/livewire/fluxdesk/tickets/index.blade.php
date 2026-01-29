<div class="space-y-4">
    <div class="flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
        <div class="flex-1">
            <label class="text-sm text-gray-600">Search</label>
            <input type="text" class="w-full rounded border p-2" placeholder="Search tickets..." wire:model.live="q" />
        </div>

        <div class="flex gap-2 flex-wrap">
            <div>
                <label class="text-sm text-gray-600">Status</label>
                <select class="rounded border p-2" wire:model.live="status">
                    <option value="any">Any</option>
                    <option value="open">Open</option>
                    <option value="pending">Pending</option>
                    <option value="solved">Solved</option>
                </select>
            </div>
            <div>
                <label class="text-sm text-gray-600">Priority</label>
                <select class="rounded border p-2" wire:model.live="priority">
                    <option value="any">Any</option>
                    <option value="low">Low</option>
                    <option value="normal">Normal</option>
                    <option value="high">High</option>
                </select>
            </div>
            <div>
                <label class="text-sm text-gray-600">Assigned</label>
                <select class="rounded border p-2" wire:model.live="assigned">
                    <option value="any">Any</option>
                    <option value="me">Me</option>
                    <option value="unassigned">Unassigned</option>
                </select>
            </div>
            <div>
                <label class="text-sm text-gray-600">Sort</label>
                <select class="rounded border p-2" wire:model.live="sort">
                    <option value="newest">Newest</option>
                    <option value="oldest">Oldest</option>
                    <option value="priority">Priority</option>
                </select>
            </div>
        </div>
    </div>

    <div class="rounded bg-white shadow">
        <div class="border-b p-3 font-medium">Tickets</div>

        <div class="divide-y">
            @forelse($tickets as $ticket)
                <a href="{{ route('fluxdesk.tickets.show', $ticket->id) }}" class="block p-3 hover:bg-gray-50">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <div class="font-medium">#{{ $ticket->id }} — {{ $ticket->subject }}</div>
                            <div class="text-sm text-gray-600">
                                {{ $ticket->customer->name ?? 'Unknown customer' }}
                                • {{ ucfirst($ticket->status) }} • {{ ucfirst($ticket->priority) }}
                            </div>
                        </div>
                        <div class="text-sm text-gray-500">{{ $ticket->created_at?->diffForHumans() }}</div>
                    </div>
                </a>
            @empty
                <div class="p-6 text-center text-gray-600">No tickets found.</div>
            @endforelse
        </div>

        <div class="p-3">
            {{ $tickets->links() }}
        </div>
    </div>

    <div class="text-sm text-gray-600">
        TODO(fullstack): Replace inputs with Flux UI components and improve UX (loading/empty/error states).
    </div>
</div>
