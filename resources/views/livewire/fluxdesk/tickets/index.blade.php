<div class="space-y-4">
    @if(session('error'))
        <div class="rounded text-red-800 shadow p-4">
            <div class="flex items-start justify-between gap-4">
                {{ session('error') }}
            </div>
        </div>
    @endif
    <div class="flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
        <div class="flex-1">
            <flux:label class="text-sm text-gray-600">Search</flux:label>
            <flux:input type="text" class="w-full rounded border p-2" placeholder="Search tickets..." wire:model.live="q" />
        </div>

        <div class="flex gap-2 flex-wrap">
            <div>
                <flux:label class="text-sm text-gray-600">Status</flux:label>
                <flux:select class="rounded border p-2" wire:model.live="status">
                    <flux:select.option value="any">Any</flux:select.option>
                    <flux:select.option value="open">Open</flux:select.option>
                    <flux:select.option value="pending">Pending</flux:select.option>
                    <flux:select.option value="solved">Solved</flux:select.option>
                </flux:select>
            </div>
            <div>
                <flux:label class="text-sm text-gray-600">Priority</flux:label>
                <flux:select class="rounded border p-2" wire:model.live="priority">
                    <flux:select.option value="any">Any</flux:select.option>
                    <flux:select.option value="low">Low</flux:select.option>
                    <flux:select.option value="normal">Normal</flux:select.option>
                    <flux:select.option value="high">High</flux:select.option>
                </flux:select>
            </div>
            <div>
                <flux:label class="text-sm text-gray-600">Assigned</flux:label>
                <flux:select class="rounded border p-2" wire:model.live="assigned">
                    <flux:select.option value="any">Any</flux:select.option>
                    <flux:select.option value="me">Me</flux:select.option>
                    <flux:select.option value="unassigned">Unassigned</flux:select.option>
                </flux:select>
            </div>
            <div>
                <flux:label class="text-sm text-gray-600">Sort</flux:label>
                <flux:select class="rounded border p-2" wire:model.live="sort">
                    <flux:select.option value="newest">Newest</flux:select.option>
                    <flux:select.option value="oldest">Oldest</flux:select.option>
                    <flux:select.option value="priority">Priority</flux:select.option>
                </flux:select>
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
                                For: <flux:badge color="zinc">{{ $ticket->customer->name ?? 'Unknown customer' }}</flux:badge>
                                Status: <flux:badge :color="$ticket->status === 'open' ? 'lime' : ($ticket->status === 'pending' ? 'yellow' : 'red')">{{ ucfirst($ticket->status) }}</flux:badge>
                                Priority: <flux:badge :color="$ticket->priority === 'low' ? 'lime' : ($ticket->priority === 'normal' ? 'yellow' : 'red')">{{ ucfirst($ticket->priority) }}</flux:badge>
                                Messages: <flux:badge color="zinc">{{ $ticket->messages_count }}</flux:badge>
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
</div>
