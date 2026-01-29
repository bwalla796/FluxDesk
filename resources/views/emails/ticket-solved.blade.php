<div>
    <p>Hello {{ $ticket->customer->name }},</p>
    <p>Your ticket <strong>#{{ $ticket->id }}</strong> ({{ $ticket->subject }}) has been marked as <strong>solved</strong>.</p>
    <p>If you still need help, reply to this email or create a new ticket.</p>
</div>
