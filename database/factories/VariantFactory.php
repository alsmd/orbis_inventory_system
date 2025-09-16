<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Variant;

class VariantFactory extends Factory
{
    protected $model = Variant::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->unique()->randomElement([
                'cor', 'tamanho', 'material', 'estampa', 'voltagem'
            ]),
        ];
    }
}