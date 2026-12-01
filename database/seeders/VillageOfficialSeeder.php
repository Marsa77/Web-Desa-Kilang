<?php

namespace Database\Seeders;

use App\Models\VillageOfficial;
use Illuminate\Database\Seeder;

/**
 * Melengkapi struktur perangkat desa agar halaman publik
 * /pemerintah-desa sepenuhnya berasal dari database.
 *
 * Nama pejabat yang belum diketahui dibiarkan kosong; admin
 * dapat mengisinya melalui menu Perangkat Desa.
 */
class VillageOfficialSeeder extends Seeder
{
    public function run(): void
    {
        $officials = [
            // Kepala Desa & Sekretaris (sudah dibuat oleh migration, dijaga tetap sinkron)
            ['name' => 'WIRIYADI, S.Ap', 'position' => 'Kepala Desa', 'category' => 'kepala_desa', 'sort_order' => 1],
            ['name' => 'Lalu Herianto', 'position' => 'Sekretaris Desa', 'category' => 'sekretaris', 'sort_order' => 2],

            // Kepala Urusan
            ['name' => '', 'position' => 'Kaur Pemerintahan', 'category' => 'kaur', 'sort_order' => 10],
            ['name' => '', 'position' => 'Kaur Pembangunan', 'category' => 'kaur', 'sort_order' => 11],
            ['name' => '', 'position' => 'Kaur Kesra', 'category' => 'kaur', 'sort_order' => 12],
            ['name' => '', 'position' => 'Kaur Keuangan', 'category' => 'kaur', 'sort_order' => 13],

            // Kepala Dusun
            ['name' => '', 'position' => 'Kepala Dusun Kilang Selatan', 'category' => 'kadus', 'sort_order' => 20],
            ['name' => '', 'position' => 'Kepala Dusun Kilang Utara', 'category' => 'kadus', 'sort_order' => 21],
            ['name' => '', 'position' => 'Kepala Dusun Pulesari', 'category' => 'kadus', 'sort_order' => 22],
            ['name' => '', 'position' => 'Kepala Dusun Mekar Jaya', 'category' => 'kadus', 'sort_order' => 23],
            ['name' => '', 'position' => 'Kepala Dusun Gunung Malang', 'category' => 'kadus', 'sort_order' => 24],
            ['name' => '', 'position' => 'Kepala Dusun Bendung Selatan', 'category' => 'kadus', 'sort_order' => 25],
            ['name' => '', 'position' => 'Kepala Dusun Bendung Utara', 'category' => 'kadus', 'sort_order' => 26],
            ['name' => '', 'position' => 'Kepala Dusun Lengkok', 'category' => 'kadus', 'sort_order' => 27],
            ['name' => '', 'position' => 'Kepala Dusun Otak Desa', 'category' => 'kadus', 'sort_order' => 28],

            // Badan Permusyawaratan Desa
            ['name' => '', 'position' => 'Ketua BPD', 'category' => 'bpd', 'sort_order' => 30],
            ['name' => '', 'position' => 'Sekretaris BPD', 'category' => 'bpd', 'sort_order' => 31],
        ];

        foreach ($officials as $official) {
            VillageOfficial::updateOrCreate(
                [
                    'position' => $official['position'],
                    'category' => $official['category'],
                ],
                [
                    'name' => $official['name'],
                    'sort_order' => $official['sort_order'],
                ]
            );
        }
    }
}
