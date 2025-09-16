<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\{
    Sale, SaleItem, SaleItemDiscount,
    ProductVariant, ProductDiscount,
    StockMovement, Employee, User, Sector,
    ProductSector, ProductVariantSector
};
use Illuminate\Support\Arr;
use Carbon\Carbon;

class SaleSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();
        $employees = Employee::all();
        $sectors = Sector::all();
       

        for ($i = 0; $i < 50; $i++) {
            $variants = ProductVariant::where('current_stock', '>', 0)->get();
            if ($variants->count() == 0){
                print("Empty Stock");
                return;
            }
            
            $employee = $employees->random();
            $sector = $sectors->random(); // fixo por venda
            $startDate = Carbon::now()->subYears(1);
            $endDate = Carbon::now();

            $sale = Sale::create([
                'employee_id' => $employee->id,
                'sector_id' => $sector->id,
                'user_id' => $user->id,
                'total' => 0,
                'payment_method' => Arr::random(['cash', 'card', 'pix']),
                'description' => 'Venda automática #' . ($i + 1),
                'sale_date' => Carbon::createFromTimestamp(
                    rand($startDate->timestamp, $endDate->timestamp)
                )->toDateTimeString(),
            ]);

            $saleTotal = 0;
            $items = $variants->random(rand(1, $variants->count()));

            foreach ($items as $variant) {
                if ($variant->current_stock < 3 )
                    break;
                $quantity = rand(1, 3);
                $unitPrice = $variant->avarage_cost * rand(130, 170) / 100;
                $unitPriceAfterDiscount = $unitPrice;
                $total = $unitPrice * $quantity;

                $discount = $variant->activeDiscount()->first();
                if ($discount) {
                    if ($discount->discont_type === 'percentual') {
                        $unitPriceAfterDiscount = $unitPrice * (1 - ($discount->discont_value / 100));
                    } elseif ($discount->discont_type === 'valor_fixo') {
                        $unitPriceAfterDiscount = max(0, $unitPrice - $discount->discont_value);
                    }
                    $total = $unitPriceAfterDiscount * $quantity;
                }

                $saleItem = SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_variant_id' => $variant->id,
                    'quantity' => $quantity,
                    'unit_price' => round($unitPrice, 2),
                    'unit_price_after_discount' => round($unitPriceAfterDiscount, 2),
                    'total' => round($total, 2),
                ]);

                if ($discount) {
                    SaleItemDiscount::create([
                        'sale_item_id' => $saleItem->id,
                        'product_discount_id' => $discount->id,
                    ]);
                }

                // Atualiza estoque do variant
                $variant->decrement('current_stock', $quantity);

                // Atualiza relação product_variant_sector
                $pvs = ProductVariantSector::where('product_variant_id', $variant->id)
                    ->where('sector_id', $sector->id)
                    ->first();

                if ($pvs) {
                    $pvs->decrement('current_stock', $quantity);
                }

                // Atualiza relação product_sector
                $product = $variant->product;

                if ($product) {
                    $ps = ProductSector::where('product_id', $product->id)
                        ->where('sector_id', $sector->id)
                        ->first();

                    if ($ps) {
                        $ps->decrement('current_stock', $quantity);
                    }

                    // Atualiza o estoque total do produto
                    $totalStock = $product->productVariants->sum('current_stock');
                    $product->update([
                        'current_stock' => $totalStock,
                    ]);
                }

                // Cria movementação de saída
                StockMovement::create([
                    'type' => 'exit',
                    'reason' => 'product_sold',
                    'quantity' => $quantity,
                    'cost_price' => $variant->avarage_cost,
                    'sale_price' => $unitPriceAfterDiscount,
                    'description' => 'Venda gerada automaticamente',
                    'product_variant_id' => $variant->id,
                    'sale_id' => $sale->id,
                    'employee_id' => $employee->id,
                    'user_id' => $user->id,
                    'sector_id' => $sector->id,
                    'movement_date' => now(),
                ]);

                $saleTotal += $total;
            }

            // Atualiza total da venda após os itens
            $sale->update(['total' => round($saleTotal, 2)]);
        }
    }
}
