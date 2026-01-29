<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Tag;
use App\Models\Ticket;
use App\Models\TicketMessage;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class FluxDeskSeeder extends Seeder
{
    public function run(): void
    {
        // Create users (assumes default App\Models\User exists)
        $admin = User::query()->firstOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Admin', 'password' => Hash::make('password')]
        );

        $agent = User::query()->firstOrCreate(
            ['email' => 'agent@example.com'],
            ['name' => 'Agent', 'password' => Hash::make('password')]
        );

        // Customers
        $customers = Customer::factory()->count(12)->create();

        // Tags
        $tags = Tag::factory()->count(8)->create();

        // Tickets + messages
        Ticket::factory()->count(25)
            ->state(fn () => ['assigned_to' => (rand(0, 1) ? $agent->id : null)])
            ->for($customers->random())
            ->create()
            ->each(function (Ticket $ticket) use ($admin, $agent, $tags) {
                $ticket->tags()->attach($tags->random(rand(0, 3))->pluck('id')->all());

                TicketMessage::factory()->count(rand(1, 4))
                    ->state(fn () => ['ticket_id' => $ticket->id, 'author_id' => (rand(0, 1) ? $agent->id : $admin->id)])
                    ->create();
            });
    }
}
