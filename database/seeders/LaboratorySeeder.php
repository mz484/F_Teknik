<?php

namespace Database\Seeders;

use App\Models\Laboratory;
use App\Models\StudyProgram;
use Illuminate\Database\Seeder;

class LaboratorySeeder extends Seeder
{
    public function run(): void
    {
        $programIds = StudyProgram::query()->pluck('id', 'slug');

        $laboratories = [
            [
                'study_program' => 'teknik-informatika',
                'name' => 'Lab Komputasi Cerdas',
                'slug' => 'lab-komputasi-cerdas',
                'location' => 'Gedung A Lt. 3',
                'capacity' => 40,
                'head_name' => 'Dr. Fajar Nugroho, S.Kom., M.Kom.',
                'description' => '40 workstation GPU untuk riset pembelajaran mesin, analitik data besar, dan grafika komputer.',
            ],
            [
                'study_program' => 'teknik-elektro',
                'name' => 'Lab Robotika & Otomasi',
                'slug' => 'lab-robotika-otomasi',
                'location' => 'Gedung B Lt. 2',
                'capacity' => 30,
                'head_name' => 'Dr. Eng. Sari Puspita, S.T., M.T.',
                'description' => 'Dilengkapi lengan robot 6-axis, PLC industri, sensor LiDAR, dan stasiun pengujian kontrol.',
            ],
            [
                'study_program' => 'teknik-sipil',
                'name' => 'Lab Struktur & Material',
                'slug' => 'lab-struktur-material',
                'location' => 'Gedung C Lt. 1',
                'capacity' => 25,
                'head_name' => 'Ir. Danu Prasetyo, M.T.',
                'description' => 'Universal Testing Machine 1000 kN, mesin uji getar, dan peralatan karakterisasi material.',
            ],
            [
                'study_program' => 'teknik-elektro',
                'name' => 'Lab Energi Terbarukan',
                'slug' => 'lab-energi-terbarukan',
                'location' => 'Gedung B Lt. 4',
                'capacity' => 24,
                'head_name' => 'Dr. Maya Andini, S.T., M.Sc.',
                'description' => 'Emulator panel surya, sistem penyimpanan baterai, dan mikro-grid untuk riset transisi energi.',
            ],
            [
                'study_program' => 'teknik-mesin',
                'name' => 'Lab Manufaktur Digital',
                'slug' => 'lab-manufaktur-digital',
                'location' => 'Gedung D Lt. 1',
                'capacity' => 32,
                'head_name' => 'Ir. Rudi Hartono, M.Eng.',
                'description' => 'Mesin CNC, printer 3D metal-polymer, dan lini perakitan fleksibel untuk prototipe produk.',
            ],
            [
                'study_program' => 'arsitektur',
                'name' => 'Studio Arsitektur & Kota',
                'slug' => 'studio-arsitektur-kota',
                'location' => 'Gedung E Lt. 2',
                'capacity' => 36,
                'head_name' => 'Dr. Nabila Rahma, S.T., M.Ars.',
                'description' => 'Ruang kerja desain, maket digital, dan perangkat BIM untuk perancangan kota tropis adaptif.',
            ],
            [
                'study_program' => 'teknik-industri',
                'name' => 'Lab Ergonomi & Sistem Produksi',
                'slug' => 'lab-ergonomi-sistem-produksi',
                'location' => 'Gedung D Lt. 3',
                'capacity' => 28,
                'head_name' => 'Dr. Aditya Kurniawan, S.T., M.T.',
                'description' => 'Simulasi lini produksi, pengukuran ergonomi, dan perangkat lunak optimasi rantai pasok.',
            ],
            [
                'study_program' => 'teknik-sipil',
                'name' => 'Lab Geoteknik & Lingkungan',
                'slug' => 'lab-geoteknik-lingkungan',
                'location' => 'Gedung C Lt. 2',
                'capacity' => 22,
                'head_name' => 'Dr. Wulan Maharani, S.T., M.T.',
                'description' => 'Alat uji tanah, permebilitas, kualitas air, dan pemodelan risiko bencana geohidrologi.',
            ],
        ];

        foreach ($laboratories as $data) {
            $programId = $programIds[$data['study_program']] ?? null;

            if ($programId === null) {
                continue;
            }

            Laboratory::updateOrCreate(
                ['slug' => $data['slug']],
                [
                    'study_program_id' => $programId,
                    'name' => $data['name'],
                    'location' => $data['location'],
                    'capacity' => $data['capacity'],
                    'head_name' => $data['head_name'],
                    'description' => $data['description'],
                    'image_path' => null,
                ],
            );
        }
    }
}
