<?php

namespace Database\Seeders;

use App\Models\Resident;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin DesaKilang',
            'email' => 'admin@gmail.com',
            'password' => 'password',
            'status' => 'approved',
            'role_id' => '1', // => 'Admin'
        ]);

        User::create([
            'name' => 'Penduduk 1',
            'email' => 'penduduk1@gmail.com',
            'password' => 'password',
            'status' => 'approved',
            'role_id' => '2', // => 'user'
        ]);

        Resident::create([
            'nik' => '123456789098765',
            'name' => 'Penduduk 1',
            'gender' => 'male',
            'birth_date' => '2005-01-01',
            'birth_place' => 'Kilang',
            'address' => 'Kilang',
            'marital_status' => 'single',

        ]);
    }
}
