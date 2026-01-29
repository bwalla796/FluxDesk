<div class="space-y-4">
    @if(session('error'))
        <div class="rounded text-red-800 shadow p-4">
            <div class="flex items-start justify-between gap-4">
                {{ session('error') }}
            </div>
        </div>
    @endif
    <div class="rounded bg-white shadow p-4">
        <div class="flex items-start justify-between gap-4">
            <div>
                <div class="text-sm text-gray-500">Ticket #{{ $ticket->id }}</div>
                <h2 class="text-xl font-semibold">{{ $ticket->subject }}</h2>
                <div class="text-sm text-gray-600">
                    Customer: {{ $ticket->customer->name ?? 'Unknown' }} ({{ $ticket->customer->email ?? 'n/a' }})
                </div>
            </div>

            <div class="flex gap-2 flex-wrap">
                <flux:button class="rounded border px-3 py-2" wire:click="assignToMe" :disabled="$ticket->assigned_to == auth()->id()">Assign to me</flux:button>
                <select class="rounded border p-2" wire:change="setStatus($event.target.value)">
                    <option value="open" @selected($ticket->status==='open')>Open</option>
                    <option value="pending" @selected($ticket->status==='pending')>Pending</option>
                    <option value="solved" @selected($ticket->status==='solved')>Solved</option>
                </select>
                <select class="rounded border p-2" wire:change="setPriority($event.target.value)">
                    <option value="low" @selected($ticket->priority==='low')>Low</option>
                    <option value="normal" @selected($ticket->priority==='normal')>Normal</option>
                    <option value="high" @selected($ticket->priority==='high')>High</option>
                </select>
            </div>
        </div>

        <div class="mt-3 text-sm text-gray-500">
            Status: <flux:badge :color="$ticket->status === 'open' ? 'lime' : ($ticket->status === 'pending' ? 'yellow' : 'red')"><strong>{{ ucfirst($ticket->status) }}</strong></flux:badge>
            Priority: <flux:badge :color="$ticket->priority === 'low' ? 'lime' : ($ticket->priority === 'normal' ? 'yellow' : 'red')"><strong>{{ ucfirst($ticket->priority) }}</strong></flux:badge>
            Created: <flux:badge color="zinc">{{ $ticket->created_at?->toDayDateTimeString() }}</flux:badge>
        </div>
    </div>

    <div class="rounded bg-white shadow">
        <div class="border-b p-3 font-medium">Messages</div>
        <div class="divide-y">
            @foreach($ticket->messages as $msg)
                <div class="p-3">
                    <div class="text-sm text-gray-500">
                        {{ $msg->author->email ?? 'system' }} • {{ $msg->created_at?->diffForHumans() }}
                    </div>
                    <div class="mt-1 whitespace-pre-wrap">{{ $msg->body }}</div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="rounded bg-white shadow p-4">
        <div class="font-medium mb-2">
            Reply
            <flux:error name="addMessage" />
        </div>
        <flux:textarea class="w-full rounded border p-2" rows="4" wire:model="messageBody" placeholder="Write a reply..."></flux:textarea>
        <div class="mt-2 flex justify-end">
            <flux:button class="rounded bg-black text-white px-4 py-2" wire:click="addMessage" wire:loading.attr="disabled">Send</flux:button>
        </div>
    </div>
</div>
