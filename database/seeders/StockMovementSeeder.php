<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ProductVariant;
use App\Models\StockMovement;
use App\Models\Employee;
use App\Models\User;
use App\Models\Sector;
use App\Models\Product;
use App\Models\ProductVariantSector;
use App\Models\ProductSector;

class StockMovementSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();
        $employees = Employee::all();
        $sectors = Sector::all();

        // foreach (ProductVariant::inRandomOrder()->take(10)->get() as $variant) {
        foreach (ProductVariant::all() as $variant) {
            $product = $variant->product;

            $numMovements = rand(2, 5);

            for ($i = 0; $i < $numMovements; $i++) {
                $quantity = rand(5, 30);
                $cost_price = round($variant->avarage_cost ?: rand(10, 100), 2);
                $movement_date = now()->subDays(rand(1, 30));
                $sector = $sectors->random();

                // Criar movimento de entrada
                $movement = StockMovement::create([
                    'type' => 'entry',
                    'reason' => 'initial_stock',
                    'quantity' => $quantity,
                    'cost_price' => $cost_price,
                    'description' => 'Automated stock entry',
                    'product_variant_id' => $variant->id,
                    'employee_id' => $employees->random()->id,
                    'user_id' => $user->id,
                    'sector_id' => $sector->id,
                    'movement_date' => $movement_date,
                ]);

                // Atualizar estoque e custo médio do ProductVariant
                $current_stock = $variant->current_stock ?? 0;
                $current_cost = $variant->avarage_cost ?? 0;

                $new_stock = $current_stock + $quantity;
                $new_avg_cost = $new_stock > 0
                    ? (($current_stock * $current_cost) + ($quantity * $cost_price)) / $new_stock
                    : $cost_price;

                $variant->update([
                    'current_stock' => $new_stock,
                    'avarage_cost' => round($new_avg_cost, 2),
                ]);

                // Atualizar estoque e custo médio da tabela product_variant_sector
                $variantSector = ProductVariantSector::firstOrNew([
                    'product_variant_id' => $variant->id,
                    'sector_id' => $sector->id,
                ]);

                $vs_stock = $variantSector->current_stock ?? 0;
                $vs_cost = $variantSector->avarage_cost ?? 0;

                $vs_new_stock = $vs_stock + $quantity;
                $vs_new_avg_cost = $vs_new_stock > 0
                    ? (($vs_stock * $vs_cost) + ($quantity * $cost_price)) / $vs_new_stock
                    : $cost_price;

                $variantSector->current_stock = $vs_new_stock;
                $variantSector->avarage_cost = round($vs_new_avg_cost, 2);
                $variantSector->minimum_stock_level = $variantSector->minimum_stock_level ?? 5;
                $variantSector->save();

                // Atualizar estoque e custo médio da tabela product_sector
                $productSector = ProductSector::firstOrNew([
                    'product_id' => $product->id,
                    'sector_id' => $sector->id,
                ]);

                $ps_stock = $productSector->current_stock ?? 0;
                $ps_cost = $productSector->avarage_cost ?? 0;

                $ps_new_stock = $ps_stock + $quantity;
                $ps_new_avg_cost = $ps_new_stock > 0
                    ? (($ps_stock * $ps_cost) + ($quantity * $cost_price)) / $ps_new_stock
                    : $cost_price;

                $productSector->current_stock = $ps_new_stock;
                $productSector->avarage_cost = round($ps_new_avg_cost, 2);
                $productSector->minimum_stock_level = $productSector->minimum_stock_level ?? 10;
                $productSector->save();
            }

            // Atualiza o produto com base em todas as variantes
            if ($product) {
                $totalStock = $product->productVariants->sum('current_stock');
                $totalCost = $product->productVariants->sum(function ($v) {
                    return $v->current_stock * $v->avarage_cost;
                });

                $product->update([
                    'current_stock' => $totalStock,
                    'avarage_cost' => $totalStock > 0 ? round($totalCost / $totalStock, 2) : 0,
                ]);
            }
        }
    }
}
