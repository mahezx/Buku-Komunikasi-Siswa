<?php

namespace Database\Seeders;

use App\Models\Siswa;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use Faker\Factory as Faker;

class SiswaSeeder extends Seeder
{

    public function run()
    {
        // ==== SEEDER ==== //
        // Siswa::insert([
        //     'nama_siswa' => 'Mahesa',
        //     'gambar' => null,
        //     'nisn' => 326674815,
        //     'jenis_kelamin' => 'Laki-laki',
        //     'alamat' => 'Bali, Indonesia',
        //     'no_telp' => 81967283927,
        //     'email'=> 'mahesa@gmail.com',
        //     'password'=> 'siswa',
        //     'kelas_id' => 1,
        //     'poin'=>0,
        //     'created_at' => now(),
        //     'updated_at' => now(), 
        // ]);

        // ==== FAKER ==== //

            $faker = Faker::create();

            for($i = 1; $i <= 10; $i++){
            Siswa::insert([
                'nama_siswa' => $faker->name,
                'nisn' => $faker->numberBetween(1111111111, 9999999999),
                'jenis_kelamin' => $faker -> randomElement(['Laki-laki', 'Perempuan']),
                'alamat' => $faker -> address,
                'email' => $faker -> email,
                'password' => $faker -> text,
                'no_telp' => $faker -> phoneNumber,
                'kelas_id' => $faker -> randomDigitNotNull(),
                'poin' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

        }
    }
}
