<?php

namespace Database\Seeders;

use App\Models\HrSolution;
use Illuminate\Database\Seeder;

class HrSolutionSeeder extends Seeder
{
    public function run(): void
    {
        $solutions = [
            [
                'name' => 'Manajemen Staff',
                'icon_key' => 'users',
            ],
            [
                'name' => 'Absensi',
                'icon_key' => 'calendar-days',
            ],
            [
                'name' => 'Cuti & Izin',
                'icon_key' => 'calendar-date-range',
            ],
            [
                'name' => 'Lembur',
                'icon_key' => 'clock',
            ],
            [
                'name' => 'Reimburse',
                'icon_key' => 'document-plus',
            ],
            [
                'name' => 'Slip Gaji',
                'icon_key' => 'credit-card',
            ],
        ];

        foreach ($solutions as $index => $solution) {
            HrSolution::firstOrCreate(
                ['name' => $solution['name']],
                [
                    'description' => null,
                    'icon_key' => $solution['icon_key'],
                    'icon_path' => null,
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ],
            );
        }
    }
}