<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Sector;
use App\Models\User;

class SectorSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();

        if ($user) {
            $sectors = [
                'Setor 1',
                'Setor 2',
                'Setor 3',
                'Setor 4',
            ];

            foreach ($sectors as $name) {
                Sector::create([
                    'name' => $name,
                    'user_id' => $user->id,
                ]);
            }
        }
    }
}
