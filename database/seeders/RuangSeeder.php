<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Ruang;

class RuangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ruangs = [
            ['nama_ruang' => 'FASILKOM LAB DASAR 2', 'lokasi' => 'Lantai 3 FASILKOM'],
            ['nama_ruang' => 'FASILKOM 4.80-6', 'lokasi' => 'Lantai 4 FASILKOM'],
            ['nama_ruang' => 'FASILKOM 4.79-5', 'lokasi' => 'Lantai 4 FASILKOM'],
            ['nama_ruang' => 'FASILKOM LAB LANJUT 2', 'lokasi' => 'Lantai 3 FASILKOM'],
            ['nama_ruang' => 'RUANG VIRTUAL', 'lokasi' => 'GOOGLE MEET'],
            ['nama_ruang' => 'FASILKOM 4.77-3', 'lokasi' => 'Lantai 4 FASILKOM'],
        ];

        foreach ($ruangs as $r) {
            Ruang::create($r);
        }
    }
}