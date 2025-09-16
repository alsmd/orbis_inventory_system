<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\ProductVariantAttribute;
use App\Models\AttributeOption;

class ProductVariantSeeder extends Seeder
{
    public function run(): void
    {
        $products = Product::all();
        $variantOptions = AttributeOption::all();

        foreach ($products as $product) {
            // Cria de 1 a 3 variantes para cada produto
            $numVariants = rand(1, 3);

            for ($i = 0; $i < $numVariants; $i++) {
                $variant = ProductVariant::factory()->create([
                    'product_id' => $product->id,
                ]);

                // Associa de 1 a 2 variant_options (ex: cor + tamanho)
                $options = $variantOptions->random(rand(1, 2));

                foreach ($options as $option) {
                    ProductVariantAttribute::create([
                        'product_variant_id' => $variant->id,
                        'attribute_option_id' => $option->id,
                    ]);
                }
            }
        }
    }
}
