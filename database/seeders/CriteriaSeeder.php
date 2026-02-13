<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Criteria;

class CriteriaSeeder extends Seeder
{
    public function run(): void
    {
        $criteria = [
            [
                'code' => 'C1',
                'name' => 'Nilai Rapor',
                'type' => 'benefit',
                'weight' => 0.30,
                'description' => 'Rata-rata nilai rapor semester terakhir (skala 0-100)',
                'is_active' => true,
            ],
            [
                'code' => 'C2',
                'name' => 'Penghasilan Orang Tua',
                'type' => 'cost',
                'weight' => 0.40,
                'description' => 'Penghasilan orang tua per bulan dalam jutaan rupiah (semakin rendah semakin prioritas)',
                'is_active' => true,
            ],
            [
                'code' => 'C3',
                'name' => 'Jumlah Tanggungan',
                'type' => 'benefit',
                'weight' => 0.20,
                'description' => 'Jumlah anak/tanggungan dalam keluarga (semakin banyak semakin prioritas)',
                'is_active' => true,
            ],
            [
                'code' => 'C4',
                'name' => 'Kehadiran',
                'type' => 'benefit',
                'weight' => 0.10,
                'description' => 'Persentase kehadiran siswa (0-100)',
                'is_active' => true,
            ],
        ];

        foreach ($criteria as $criterion) {
            Criteria::create($criterion);
        }
    }
}
