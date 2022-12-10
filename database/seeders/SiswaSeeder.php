<?php

namespace Database\Seeders;

use App\Models\Siswa;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class SiswaSeeder extends Seeder
{

    public function run()
    {
        Siswa::insert([
            'nama_siswa' => 'Adhen',
            'gambar' => null,
            'kelas' => 'XI',
            'jurusan' => 'Animasi',
            'nisn' => 326674815,
            'jenis_kelamin' => 'Laki-laki',
            'alamat' => 'Bali, Indonesia',
            'no_telp' => 81967283927,
            'email'=> 'adhen@gmail.com',
            'password'=> 'siswa',
            'guru_id' => 1,
            'poin_id'=>null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
