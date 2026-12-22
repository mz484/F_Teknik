<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $posts = [
            [
                'title' => 'Tim Robotika FT Raih Juara 1 Kontes Robot Otonom Nasional',
                'slug' => 'tim-robotika-ft-raih-juara-1-kontes-robot-otonom-nasional',
                'days_ago' => 2,
                'content' => $this->content(
                    'Tim robotika Fakultas Teknik berhasil meraih juara pertama pada Kontes Robot Otonom Nasional 2026. Robot karya mahasiswa dirancang untuk menavigasi lintasan dinamis menggunakan kombinasi LiDAR, kamera stereo, dan algoritma pengambilan keputusan berbasis pembelajaran mesin.',
                    'Kompetisi diikuti 42 perguruan tinggi dari seluruh Indonesia. Penilaian mencakup kecepatan penyelesaian misi, ketepatan navigasi, dan kualitas dokumentasi teknis.',
                    'Kemenangan ini menjadi bagian dari penguatan ekosistem riset robotika di lingkungan fakultas. Tim akan melanjutkan pengujian pada skenario gudang otomatis bersama mitra industri.',
                ),
            ],
            [
                'title' => 'Penandatanganan MoU Riset Baterai Kendaraan Listrik Bersama PT Energi Nusantara',
                'slug' => 'penandatanganan-mou-riset-baterai-kendaraan-listrik',
                'days_ago' => 6,
                'content' => $this->content(
                    'Fakultas Teknik menandatangani nota kesepahaman dengan PT Energi Nusantara untuk pengembangan baterai kendaraan listrik. Kerja sama mencakup penggunaan bersama peralatan uji, pendanaan riset terapan, serta magang bagi mahasiswa semester akhir.',
                    'Fokus awal riset adalah manajemen termal baterai dan estimasi umur pakai pada kondisi iklim tropis. Hasil pengujian akan dibuka sebagai studi kasus dalam mata kuliah pilihan.',
                    'Program magang direncanakan menerima 12 mahasiswa per semester dari Teknik Elektro, Teknik Mesin, dan Teknik Industri.',
                ),
            ],
            [
                'title' => 'Simposium Infrastruktur Hijau 2026 Hadirkan Pakar Teknik Sipil Asia Tenggara',
                'slug' => 'simposium-infrastruktur-hijau-2026',
                'days_ago' => 8,
                'content' => $this->content(
                    'Simposium Infrastruktur Hijau 2026 mempertemukan akademisi, perencana kota, dan praktisi konstruksi dari lima negara. Diskusi utama menyoroti material beton rendah karbon, desain drainase perkotaan, dan pembiayaan proyek berketahanan iklim.',
                    'Lebih dari 300 peserta menghadiri rangkaian sesi pleno dan delapan kelas paralel. Mahasiswa juga menyajikan poster tugas akhir bertema transportasi publik dan pemodelan banjir.',
                    'Prosiding presentasi terpilih akan diterbitkan pada awal 2027 dan dibuka untuk umum melalui repositori fakultas.',
                ),
            ],
            [
                'title' => 'Laboratorium AI Terpadu FT Mulai Beroperasi Januari 2027',
                'slug' => 'laboratorium-ai-terpadu-mulai-beroperasi',
                'days_ago' => 11,
                'content' => $this->content(
                    'Laboratorium AI Terpadu akan mulai beroperasi pada Januari 2027. Fasilitas ini menyatukan klaster GPU, ruang kolaborasi, dan perangkat akuisisi data yang dapat dipakai bersama oleh mahasiswa dan dosen dari seluruh program studi.',
                    'Penggunaan akan diatur melalui jadwal berbasis sistem agar kapasitas komputasi terdistribusi adil untuk praktikum, tugas akhir, dan riset dosen.',
                    'Panduan keselamatan, etika penggunaan data, dan alur pengajuan akses akan diumumkan melalui portal fakultas.',
                ),
            ],
            [
                'title' => 'Workshop IoT: Merancang Sensor Hemat Energi untuk Smart Campus',
                'slug' => 'workshop-iot-sensor-hemat-energi',
                'days_ago' => 14,
                'content' => $this->content(
                    'Workshop IoT selama dua hari diikuti 60 mahasiswa dari berbagai program studi. Peserta merakit sensor berbasis LoRa, membangun dasbor pemantauan, dan mengevaluasi konsumsi daya untuk kebutuhan kampus pintar.',
                    'Materi disampaikan oleh dosen Teknik Elektro bersama praktisi dari perusahaan penyedia perangkat mikroelektronika. Setiap kelompok menyelesaikan satu prototipe pemantauan ruang kelas.',
                    'Prototipe terbaik dilanjutkan sebagai proyek capstone pada semester berikutnya.',
                ),
            ],
            [
                'title' => 'Pengabdian Masyarakat: Desa Binaan Kini Memakai Penerangan Surya',
                'slug' => 'pengabdian-masyarakat-desa-binaan-penerangan-surya',
                'days_ago' => 21,
                'content' => $this->content(
                    'Tim pengabdian Fakultas Teknik memasang lima titik penerangan surya di desa binaan. Warga mendapatkan pelatihan perawatan panel, penggantian baterai, dan pencatatan konsumsi energi secara mandiri.',
                    'Kegiatan melibatkan dosen dan mahasiswa dari Teknik Elektro serta Teknik Industri. Evaluasi kebutuhan dilakukan bersama pemerintah desa sebelum pemasangan.',
                    'Pendampingan akan dilanjutkan selama enam bulan untuk memastikan sistem berjalan dan dapat direplikasi pada dusun lain.',
                ),
            ],
        ];

        foreach ($posts as $post) {
            Post::updateOrCreate(
                ['slug' => $post['slug']],
                [
                    'title' => $post['title'],
                    'content' => $post['content'],
                    'image_path' => null,
                    'published_at' => now()->subDays($post['days_ago']),
                ],
            );
        }
    }

    private function content(string ...$paragraphs): string
    {
        return implode("\n\n", $paragraphs);
    }
}
