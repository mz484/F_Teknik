<?php

namespace Database\Seeders;

use App\Models\Announcement;
use Illuminate\Database\Seeder;

class AnnouncementSeeder extends Seeder
{
    public function run(): void
    {
        $announcements = [
            [
                'title' => 'Jadwal Pemeliharaan Lab Komputasi Selama Libur Semester',
                'slug' => 'jadwal-pemeliharaan-lab-komputasi-libur-semester',
                'days_ago' => 1,
                'content' => 'Pemeliharaan server dan GPU berlangsung 26–30 Desember 2026. Selama periode tersebut layanan komputasi dialihkan ke Lab Manufaktur Digital. Mahasiswa yang memiliki kebutuhan mendesak dapat menghubungi admin laboratorium.',
            ],
            [
                'title' => 'Pendaftaran Asisten Praktikum Semester Genap 2026/2027',
                'slug' => 'pendaftaran-asisten-praktikum-semester-genap-2026-2027',
                'days_ago' => 4,
                'content' => 'Pendaftaran asisten praktikum dibuka hingga 9 Januari 2027 melalui portal akademik. Persyaratan: minimal semester 4, IPK 3.00, dan telah lulus mata kuliah praktikum terkait.',
            ],
            [
                'title' => 'Hibah Riset Tugas Akhir Mahasiswa Teknik Angkatan 2023',
                'slug' => 'hibah-riset-tugas-akhir-mahasiswa-teknik-2023',
                'days_ago' => 7,
                'content' => 'Tersedia hibah riset hingga Rp10 juta per tim untuk prototipe teknologi tepat guna. Proposal dikumpulkan paling lambat 20 Januari 2027 melalui koordinator program studi.',
            ],
            [
                'title' => 'Perubahan Jam Layanan Administrasi Akademik',
                'slug' => 'perubahan-jam-layanan-administrasi-akademik',
                'days_ago' => 12,
                'content' => 'Selama masa ujian, layanan administrasi akademik dibuka Senin–Jumat pukul 08.00–15.30 WIB. Layanan daring tetap tersedia melalui email dekanat.',
            ],
        ];

        foreach ($announcements as $announcement) {
            Announcement::updateOrCreate(
                ['slug' => $announcement['slug']],
                [
                    'title' => $announcement['title'],
                    'content' => $announcement['content'],
                    'published_at' => now()->subDays($announcement['days_ago']),
                ],
            );
        }
    }
}
