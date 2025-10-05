<?php

namespace Database\Seeders;

use App\Models\Mahasiswa;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class MahasiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        Mahasiswa::create([
            'nim' => '2105040001',
            'nama' => 'Budi Santoso',
            'email' => 'budi@mail.com',
            'hp' => '081234563069',
            'semester' => 5,
            'ipk' => 3.4
        ]);

        Mahasiswa::create([
            'nim' => '2105040002',
            'nama' => 'Siti Aminah',
            'email' => 'siti@gmail.com',
            'hp' => '082345673793',
            'semester' => 7,
            'ipk' => 2.9
        ]);
    }
}
