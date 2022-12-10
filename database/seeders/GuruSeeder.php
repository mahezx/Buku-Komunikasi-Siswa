<?php

namespace Database\Seeders;

use App\Models\Guru;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class GuruSeeder extends Seeder
{
    public function run()
    {
        Guru::insert([
            'nama_guru' => 'Hesti',
            'gambar' => null,
            'nip' => 3267833465,
            'jenis_kelamin' => 'Perempuan',
            'mata_pelajaran' => 'ERD',
            'alamat' => 'Bali, Indonesia',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
