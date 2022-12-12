<?php

namespace Database\Seeders;

use App\Models\Guru;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use Faker\Factory as Faker;

class GuruSeeder extends Seeder
{
    public function run()
    {
        // Guru::insert([
        //     'nama_guru' => 'Hesti',
        //     'gambar' => null,
        //     'nip' => 3267833465,
        //     'jenis_kelamin' => 'Perempuan',
        //     'mata_pelajaran' => 'ERD',
        //     'alamat' => 'Bali, Indonesia',
        //     'created_at' => now(),
        //     'updated_at' => now(),
        // ]);

        $faker = Faker::create();

            for($i = 1; $i <= 10; $i++){
            Guru::insert([
                'nama_guru' => $faker->name,
                'nip' =>  $faker->numberBetween(1111111111, 9999999999),
                'jenis_kelamin' => $faker -> randomElement(['Laki-laki', 'Perempuan']),
                'mata_pelajaran' => $faker -> randomElemet(['Matematika','Bahasa Indonesia','Sejarah','Seni Budaya','Informatika','Pendidikan Kewarganegaraan']),
                'alamat' => $faker -> address,
                'created_at' =>  now(),
                'updated_at' =>  now(),
            ]);
        }
    }
}
