<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MejaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $mejas = [
            [
                'nomor_meja' => 'A1',
                'kapasitas' => 4,
                'status' => 'tersedia',
            ],
            [
                'nomor_meja' => 'A2',
                'kapasitas' => 4,
                'status' => 'tersedia',
            ],
            [
                'nomor_meja' => 'A3',
                'kapasitas' => 4,
                'status' => 'tersedia',
            ],
            [
                'nomor_meja' => 'A4',
                'kapasitas' => 4,
                'status' => 'tersedia',
            ],
            [
                'nomor_meja' => 'A5',
                'kapasitas' => 4,
                'status' => 'tersedia',
            ],
            [
                'nomor_meja' => 'A6',
                'kapasitas' => 4,
                'status' => 'tersedia',
            ],
        ];

        foreach ($mejas as $meja) {
            \App\Models\Meja::firstOrCreate(
                ['nomor_meja' => $meja['nomor_meja']],
                $meja
            );
        }
    }
}
