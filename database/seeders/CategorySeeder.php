<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\User;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first(); // pega o único usuário criado

        if ($user) {
            Category::factory()
                ->count(5)
                ->create([
                    'user_id' => $user->id,
                ]);
        }
    }
}
