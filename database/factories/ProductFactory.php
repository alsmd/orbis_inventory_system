<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Product;
use App\Models\Category;
use App\Models\User;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->words(2, true),
            'unit_measure' => $this->faker->randomElement(['kg', 'un', 'lt', 'cm']),
            'avarage_cost' => 0,
            'current_stock' => 0,
            'minimum_stock_level' => 0,
            'sku' => $this->faker->unique()->bothify('SKU-###??'),
            'barcode' => $this->faker->unique()->ean13(),
            'category_id' => Category::inRandomOrder()->first()?->id,
            'user_id' => User::first()?->id,
            'url_photo' => $this->faker->imageUrl(100, 100, 'people', true)

        ];
    }
}
