<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\ProductPriceChange;
use App\Models\ProductVariant;
use App\Models\Employee;
use App\Models\User;

class ProductPriceChangeFactory extends Factory
{
    protected $model = ProductPriceChange::class;

    public function definition(): array
    {
        return [
            'product_variant_id' => ProductVariant::factory(), // será sobrescrito no seeder
            'employee_id' => Employee::inRandomOrder()->first()?->id,
            'user_id' => User::first()?->id,
            'price' => $this->faker->randomFloat(2, 10, 500),
            'start_date' => now(),
            'end_date' => null,
            'reason' => $this->faker->sentence(),
        ];
    }
}
