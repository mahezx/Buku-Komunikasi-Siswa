<?php

namespace Database\Seeders;

use App\Models\KelasJurusan;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use Faker\Factory as Faker;

class KelasJurusanSeeder extends Seeder
{
    public function run()
    {
            // KelasJurusan::insert([
            //     'kelas_jurusan' => 'X PPLG 1',
            //     'guru_id' => '1',
            //     'created_at' => now(),
            //     'updated_at' => now(),
            // ]);  

            $faker = Faker::create();

            for($i = 1; $i <= 10; $i++){
            KelasJurusan::insert([
                'kelas_jurusan' => $faker->randomElement(['X PPLG','X ANIMASI', 'X BRF', 'XI TKJ', 'XI TEI','XI PPLG','XI ANIMASI', 'XI BRF', 'XI TKJ', 'XI TEI','XII PPLG','XII ANIMASI', 'XII BRF', 'XII TKJ', 'XII TEI']),
                'guru_id' => $faker -> randomDigitNotNull(),
                'created_at' =>  now(),
                'updated_at' =>  now(),
            ]);
        }
    }
}