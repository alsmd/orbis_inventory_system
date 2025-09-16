<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\ProductDiscount;
use App\Models\ProductVariant;
use App\Models\Employee;
use App\Models\User;

class ProductDiscountFactory extends Factory
{
    protected $model = ProductDiscount::class;

    public function definition(): array
    {
        return [
            'product_variant_id' => ProductVariant::factory(), // será sobrescrito no seeder
            'employee_id' => Employee::inRandomOrder()->first()?->id,
            'user_id' => User::first()?->id,
            'start_date' => now(),
            'end_date' => now()->addMonth(),
            'discont_type' => 'percentual',
            'discont_value' => $this->faker->randomFloat(2, 5, 20),
        ];
    }
}
