<?php

namespace Database\Seeders;

use App\Models\Jadwal;
use App\Models\Ruang;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class JadwalSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $ruang = Ruang::first();

        Jadwal::create([
            'mata_kuliah' => 'Framework Pemrograman Web',
            'hari' => 'Selasa',
            'jam' => '10:00',
            'ruang_id' => $ruang?->id,
        ]);

        Jadwal::create([
            'mata_kuliah' => 'Komputer dan Masyarakat',
            'hari' => 'Selasa',
            'jam' => '12:30',
            'ruang_id' => $ruang?->id,
        ]);

        Jadwal::create([
            'mata_kuliah' => 'Technopreneur',
            'hari' => 'Rabu',
            'jam' => '10:00',
            'ruang_id' => $ruang?->id,
        ]);

        Jadwal::create([
            'mata_kuliah' => 'Data Mining',
            'hari' => 'Rabu',
            'jam' => '12:30',
            'ruang_id' => $ruang?->id,
        ]);

        Jadwal::create([
            'mata_kuliah' => 'Pemrograman Berbasis Mobile',
            'hari' => 'Kamis',
            'jam' => '07:30',
            'ruang_id' => $ruang?->id,
        ]);

        Jadwal::create([
            'mata_kuliah' => 'Cloud Computing',
            'hari' => 'Kamis',
            'jam' => '12:30',
            'ruang_id' => $ruang?->id,
        ]);

        Jadwal::create([
            'mata_kuliah' => 'Etika Profesi',
            'hari' => 'Jumat',
            'jam' => '07:00',
            'ruang_id' => $ruang?->id,
        ]);

        Jadwal::create([
            'mata_kuliah' => 'Blockchain',
            'hari' => 'Jumat',
            'jam' => '09:30',
            'ruang_id' => $ruang?->id,
        ]);
    }
}