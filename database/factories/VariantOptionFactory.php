<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Variant;
use App\Models\VariantOption;

class VariantOptionFactory extends Factory
{
    protected $model = VariantOption::class;

    public function definition(): array
    {
        return [
            'value' => $this->faker->word(),
            'variant_id' => Variant::inRandomOrder()->first()?->id,
        ];
    }
}