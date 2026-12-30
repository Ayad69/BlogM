<?php

namespace Database\Seeders;

use App\Models\Trimestre;
use Illuminate\Database\Seeder;

class TrimestreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $trimestres = [
            'First Term',
            'Second Term',
            'Third Term',
        ];

        foreach ($trimestres as $libTrimestre) {
            Trimestre::firstOrCreate(['libTrimestre' => $libTrimestre]);
        }
    }
}
