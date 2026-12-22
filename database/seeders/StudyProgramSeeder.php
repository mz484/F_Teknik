<?php

namespace Database\Seeders;

use App\Models\StudyProgram;
use Illuminate\Database\Seeder;

class StudyProgramSeeder extends Seeder
{
    public function run(): void
    {
        $programs = [
            [
                'name' => 'Teknik Sipil',
                'slug' => 'teknik-sipil',
                'degree' => 'S1',
                'description' => 'Fokus pada perancangan struktur, geoteknik, transportasi, dan infrastruktur hijau berkelanjutan.',
            ],
            [
                'name' => 'Teknik Mesin',
                'slug' => 'teknik-mesin',
                'degree' => 'S1',
                'description' => 'Mendalami konversi energi, desain manufaktur presisi, material lanjut, dan sistem termal industri.',
            ],
            [
                'name' => 'Teknik Elektro',
                'slug' => 'teknik-elektro',
                'degree' => 'S1',
                'description' => 'Menekuni sistem tenaga listrik, kontrol, robotika, elektronika daya, dan telekomunikasi nirkabel.',
            ],
            [
                'name' => 'Teknik Informatika',
                'slug' => 'teknik-informatika',
                'degree' => 'S1',
                'description' => 'Mempelajari rekayasa perangkat lunak, kecerdasan artifisial, keamanan siber, dan sistem terdistribusi.',
            ],
            [
                'name' => 'Teknik Industri',
                'slug' => 'teknik-industri',
                'degree' => 'S1',
                'description' => 'Mengoptimalkan sistem rantai pasok, ergonomi kerja, manajemen mutu, dan analitik operasional.',
            ],
            [
                'name' => 'Arsitektur',
                'slug' => 'arsitektur',
                'degree' => 'S1',
                'description' => 'Merancang ruang binaan tropis, kota adaptif, dan bangunan hemat energi berbasis BIM.',
            ],
        ];

        foreach ($programs as $program) {
            StudyProgram::updateOrCreate(['slug' => $program['slug']], $program);
        }
    }
}
