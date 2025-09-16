<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Attribute;
use App\Models\AttributeOption;

class VariantSeeder extends Seeder
{
    public function run(): void
    {
        // Lista de variants e opções fixas
        $variantsWithOptions = [
            'cor' => ['azul', 'vermelho', 'amarelo', 'preto', 'branco'],
            'tamanho' => ['P', 'M', 'G', 'GG', 'XG'],
            'material' => ['algodão', 'poliéster', 'jeans', 'couro'],
            'estampa' => ['liso', 'xadrez', 'floral', 'listrado'],
            'voltagem' => ['110V', '220V', 'bivolt'],
        ];

        foreach ($variantsWithOptions as $variantName => $options) {
            $variant = Attribute::create(['name' => $variantName]);

            foreach ($options as $optionValue) {
                AttributeOption::create([
                    'attribute_id' => $variant->id,
                    'value' => $optionValue,
                ]);
            }
        }
    }
}
