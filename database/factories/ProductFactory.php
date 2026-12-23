<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        return [
            'category_id' => Category::factory(),
            'gender' => fake()->randomElement(['men', 'women', 'unisex']),
            'name' => fake()->words(3, true),
            'sku' => fake()->unique()->bothify('SKU-#####'),
            'price' => fake()->randomFloat(2, 5, 120),
            'stock' => fake()->numberBetween(0, 100),
            'description' => fake()->sentence(),
            'sizes' => ['S', 'M', 'L'],
            'colors' => ['Black', 'White'],
            'is_active' => true,
        ];
    }
}
