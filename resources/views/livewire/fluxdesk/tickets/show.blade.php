<div class="space-y-4">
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
                <button class="rounded border px-3 py-2" wire:click="assignToMe">Assign to me</button>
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
            Status: <strong>{{ ucfirst($ticket->status) }}</strong> • Priority: <strong>{{ ucfirst($ticket->priority) }}</strong>
            • Created: {{ $ticket->created_at?->toDayDateTimeString() }}
        </div>

        <div class="mt-4 text-sm text-gray-600">
            TODO(fullstack): Improve header badges with Flux UI, add tags UI, and better action states.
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
        <div class="font-medium mb-2">Reply</div>
        <textarea class="w-full rounded border p-2" rows="4" wire:model="messageBody" placeholder="Write a reply..."></textarea>
        <div class="mt-2 flex justify-end">
            <button class="rounded bg-black text-white px-4 py-2" wire:click="addMessage">Send</button>
        </div>
        <div class="mt-2 text-sm text-gray-600">
            TODO(fullstack): Validation errors, disable button while loading, nicer composer with Flux UI.
        </div>
    </div>
</div>
