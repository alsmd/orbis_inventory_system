<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ProductVariant;
use App\Models\ProductPriceChange;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Support\Carbon;

class ProductPriceChangeSeeder extends Seeder
{
    public function run(): void
    {
        $variants = ProductVariant::all();
        $employees = Employee::all();
        $user = User::first();

        foreach ($variants as $variant) {
            // Define de 1 a 3 mudanças de preço
            $priceCount = rand(1, 3);
            $startDate = Carbon::now()->subMonths($priceCount);

            for ($i = 0; $i < $priceCount; $i++) {
                $endDate = $i < $priceCount - 1
                    ? (clone $startDate)->addMonth()->subDay()
                    : null; // último preço: sem fim definido

                ProductPriceChange::create([
                    'product_variant_id' => $variant->id,
                    'employee_id' => $employees->random()->id,
                    'user_id' => $user->id,
                    'price' => fake()->randomFloat(2, 10, 500),
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                    'reason' => 'Preço atualizado automaticamente',
                ]);

                // Próximo início começa no dia seguinte ao fim deste
                $startDate = $endDate ? (clone $endDate)->addDay() : now();
            }
        }
    }
}
