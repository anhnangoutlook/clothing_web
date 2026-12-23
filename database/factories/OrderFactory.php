<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'order_number' => fake()->unique()->bothify('FAS-########'),
            'status' => 'pending',
            'payment_method' => 'cash',
            'payment_status' => 'pending',
            'subtotal' => 20,
            'tax' => 0,
            'delivery_fee' => 2.5,
            'total' => 22.5,
        ];
    }
}
