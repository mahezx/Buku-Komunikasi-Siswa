<?php

namespace Database\Seeders;

use App\Models\Pelanggaran;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use Faker\Factory as Faker;

class PelanggaranSeeder extends Seeder
{
    public function run()
    {
        // Pelanggaran::insert([
        //     'bentuk_pelanggaran' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Ratione doloremque recusandae rem voluptates sequi tempora. ', 
        //     'jenis_pelanggaran' =>  'Senjata Tajam',
        //     'sanksi' => 'Lorem, ipsum dolor sit amet consectetur adipisicing elit.' ,
        //     'poin' => rand(5, 100),
        //     'created_at' => now(),
        //     'updated_at' => now(),
        // ]);

        $faker = Faker::create();

            for($i = 1; $i <= 10; $i++){
            Pelanggaran::insert([
                'bentuk_pelanggaran' => $faker->text,
                'jenis_pelanggaran' => $faker -> randomElement(['Keterlambatan','Kehadiran', 'Pakaian Seragam','Kepribadian', 'Ketertiban','Merokok','Pornografi','Senjata Tajam','Narkoba & Minuman Keras', 'Berkelahi / Tawuran', 'Intimidasi / Ancaman dengan Kekerasan']),
                'sanksi' => $faker -> paragraph,
                'poin' =>  $faker -> numberBetween(5, 100),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
