<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Employee;
use App\Models\Sector;
use App\Models\User;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();
        $sectors = Sector::all();

        if ($user && $sectors->count() >= 4) {
            // Cria os 10 funcionários
            $employees = Employee::factory()->count(10)->create();

            foreach ($employees as $index => $employee) {
                if ($index < 5) {
                    // Os 5 primeiros: 1 setor apenas
                    $employee->sectors()->attach(
                        $sectors->random(1)->pluck('id')
                    );
                } else {
                    // Os 5 últimos: 3 a 4 setores
                    $employee->sectors()->attach(
                        $sectors->random(rand(3, 4))->pluck('id')
                    );
                }
            }
        }
    }
}
