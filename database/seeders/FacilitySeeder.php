<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    public function run(): void
    {
        $facilities = [
            [
                'name' => 'Perpustakaan Teknik Terpadu',
                'description' => 'Koleksi buku, jurnal elektronik, dan ruang baca tenang dengan akses basis data internasional.',
            ],
            [
                'name' => 'Ruang Kolaborasi Mahasiswa',
                'description' => 'Ruang diskusi kelompok, papan tulis modular, dan perangkat presentasi untuk kerja proyek.',
            ],
            [
                'name' => 'Workshop Fabrikasi',
                'description' => 'Peralatan kerja kayu, logam, dan prototipe cepat dengan pendampingan teknisi laboratorium.',
            ],
            [
                'name' => 'Auditorium Fakultas',
                'description' => 'Kapasitas 300 kursi untuk kuliah tamu, seminar nasional, dan kegiatan kemahasiswaan.',
            ],
            [
                'name' => 'Ruang Ujian Berbasis Komputer',
                'description' => '80 unit komputer dengan jaringan stabil untuk ujian, sertifikasi, dan pelatihan perangkat lunak.',
            ],
            [
                'name' => 'Layanan Konseling & Karier',
                'description' => 'Pendampingan akademik, konsultasi kesejahteraan mahasiswa, dan persiapan magang atau kerja.',
            ],
        ];

        foreach ($facilities as $facility) {
            Facility::updateOrCreate(['name' => $facility['name']], $facility);
        }
    }
}
