<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\Ticket;
use Illuminate\Database\Eloquent\Factories\Factory;

class TicketFactory extends Factory
{
    protected $model = Ticket::class;

    public function definition(): array
    {
        return [
            'customer_id' => Customer::factory(),
            'subject' => $this->faker->sentence(6),
            'status' => $this->faker->randomElement(['open', 'pending', 'solved']),
            'priority' => $this->faker->randomElement(['low', 'normal', 'high']),
            'assigned_to' => null,
        ];
    }
}
