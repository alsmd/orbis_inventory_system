<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // $this->call([
        //     UserSeeder::class,
        //     CategorySeeder::class,
        //     ProductSeeder::class,
        //     VariantSeeder::class,
        //     ProductVariantSeeder::class,
        //     SectorSeeder::class,
        //     EmployeeSeeder::class,
        //     ProductPriceChangeSeeder::class,
        //     ProductDiscountSeeder::class,
        //     StockMovementSeeder::class,
        //     SaleSeeder::class,
        // ]);

         $this->call([
            UserSeeder::class,
        ]);

        // $this->call([
        //     StockMovementSeeder::class,
        //     SaleSeeder::class,
        // ]);
    }

}
