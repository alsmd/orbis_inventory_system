<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\ProductVariant;
use App\Models\Product;

class ProductVariantFactory extends Factory
{
    protected $model = ProductVariant::class;

    public function definition(): array
    {
        return [
            'product_id' => Product::inRandomOrder()->first()?->id,
            'avarage_cost' => 0,
            'current_stock' => 0,
            'url_photo' => $this->faker->imageUrl(100, 100, 'people', true),
            'minimum_stock_level' => $this->faker->numberBetween(1, 10),
            'sku' => $this->faker->unique()->bothify('PV-###??'),
            'barcode' => $this->faker->unique()->ean13(),
        ];
    }
}