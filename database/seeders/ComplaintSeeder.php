<?php

namespace Database\Seeders;

use App\Models\complaint;
use Illuminate\Database\Seeder;

class ComplaintSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        complaint::create([
            'resident_id' => 1,
            'title' => 'sampah Menumpuk pak kades',
            'content' => 'halo pak kades, sampah numpuk nih',

        ]);
    }
}
