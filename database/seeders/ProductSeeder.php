<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\User;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();
        $categories = Category::pluck('id');

        if ($user && $categories->isNotEmpty()) {
            Product::factory()->count(30)->create([
                'user_id' => $user->id,
                // category_id será atribuído aleatoriamente na factory
            ]);
        }
    }
}
