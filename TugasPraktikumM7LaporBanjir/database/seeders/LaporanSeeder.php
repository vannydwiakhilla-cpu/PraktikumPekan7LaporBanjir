<?php

namespace Database\Seeders;

use App\Http\Controllers\LaporanBanjirController;
use App\Models\Laporan;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;

class LaporanSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        for ($i = 0; $i < 12; $i++) {
            Laporan::create([
                'nama_pelapor'     => $faker->name,
                'no_hp'            => '08' . $faker->numerify('##########'),
                'lokasi'           => 'Desa ' . $faker->lastName . ', Jl. ' . $faker->streetName,
                'kecamatan'        => $faker->randomElement(LaporanBanjirController::KECAMATAN),
                'tinggi_air'       => $faker->numberBetween(10, 120),
                'tanggal_kejadian' => $faker->dateTimeBetween('-2 weeks', 'now')->format('Y-m-d'),
                'keterangan'       => $faker->sentence(8),
                'foto'             => null,
                'status'           => $faker->randomElement(Laporan::STATUS),
            ]);
        }
    }
}
