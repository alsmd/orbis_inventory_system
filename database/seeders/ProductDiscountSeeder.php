<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ProductVariant;
use App\Models\ProductDiscount;
use App\Models\Employee;
use App\Models\User;

class ProductDiscountSeeder extends Seeder
{
    public function run(): void
    {
        $variants = ProductVariant::all();
        $employees = Employee::all();
        $user = User::first();

        $discountCount = ceil($variants->count() * 0.10); // 10%

        $variantsToDiscount = $variants->random($discountCount);

        foreach ($variantsToDiscount as $variant) {
            ProductDiscount::create([
                'product_variant_id' => $variant->id,
                'employee_id' => $employees->random()->id,
                'user_id' => $user->id,
                'start_date' => now(),
                'end_date' => now()->addMonth(),
                'discont_type' => 'percentual',
                'discont_value' => fake()->randomFloat(2, 5, 20),
            ]);
        }
    }
}
