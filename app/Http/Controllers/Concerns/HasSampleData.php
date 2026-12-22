<?php

namespace App\Http\Controllers\Concerns;

use Carbon\CarbonImmutable;

/**
 * Sumber data contoh untuk fase frontend.
 *
 * Belum ada model atau migration. Seluruh data statis disimpan di lapisan
 * controller agar nanti mudah diganti dengan query Eloquent tanpa mengubah view.
 */
trait HasSampleData
{
    /**
     * @return array<int, array<string, mixed>>
     */
    protected function studyPrograms(): array
    {
        return [
            [
                'name' => 'Teknik Sipil',
                'slug' => 'teknik-sipil',
                'icon' => 'architecture',
                'accreditation' => 'Unggul',
                'degrees' => ['S1', 'S2'],
                'labs' => 5,
                'description' => 'Fokus pada perancangan struktur, geoteknik, transportasi, dan infrastruktur hijau berkelanjutan.',
            ],
            [
                'name' => 'Teknik Mesin',
                'slug' => 'teknik-mesin',
                'icon' => 'precision_manufacturing',
                'accreditation' => 'Unggul',
                'degrees' => ['S1', 'S2'],
                'labs' => 5,
                'description' => 'Mendalami konversi energi, desain manufaktur presisi, material lanjut, dan sistem termal industri.',
            ],
            [
                'name' => 'Teknik Elektro',
                'slug' => 'teknik-elektro',
                'icon' => 'bolt',
                'accreditation' => 'Unggul',
                'degrees' => ['S1', 'S2'],
                'labs' => 6,
                'description' => 'Menekuni sistem tenaga listrik, kontrol, robotika, elektronika daya, dan telekomunikasi nirkabel.',
            ],
            [
                'name' => 'Teknik Informatika',
                'slug' => 'teknik-informatika',
                'icon' => 'code',
                'accreditation' => 'Unggul',
                'degrees' => ['S1', 'S2'],
                'labs' => 5,
                'description' => 'Mempelajari rekayasa perangkat lunak, kecerdasan artifisial, keamanan siber, dan sistem terdistribusi.',
            ],
            [
                'name' => 'Teknik Industri',
                'slug' => 'teknik-industri',
                'icon' => 'hub',
                'accreditation' => 'Baik Sekali',
                'degrees' => ['S1'],
                'labs' => 4,
                'description' => 'Mengoptimalkan sistem rantai pasok, ergonomi kerja, manajemen mutu, dan analitik operasional.',
            ],
            [
                'name' => 'Arsitektur',
                'slug' => 'arsitektur',
                'icon' => 'domain',
                'accreditation' => 'Unggul',
                'degrees' => ['S1', 'PPAr'],
                'labs' => 4,
                'description' => 'Merancang ruang binaan tropis, kota adaptif, dan bangunan hemat energi berbasis BIM.',
            ],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    protected function facilities(): array
    {
        return [
            [
                'code' => 'LAB-TI-01',
                'name' => 'Lab Komputasi Cerdas',
                'slug' => 'lab-komputasi-cerdas',
                'description' => '40 workstation GPU untuk riset pembelajaran mesin, analitik data besar, dan grafika komputer.',
                'location' => 'Gedung A Lt. 3',
                'capacity' => 40,
                'program' => 'Teknik Informatika',
                'status' => 'Tersedia',
                'media' => ['icon' => 'dns', 'tone' => 'primary', 'label' => 'Komputasi'],
            ],
            [
                'code' => 'LAB-TE-04',
                'name' => 'Lab Robotika & Otomasi',
                'slug' => 'lab-robotika-otomasi',
                'description' => 'Dilengkapi lengan robot 6-axis, PLC industri, sensor LiDAR, dan stasiun pengujian kontrol.',
                'location' => 'Gedung B Lt. 2',
                'capacity' => 30,
                'program' => 'Teknik Elektro',
                'status' => 'Tersedia',
                'media' => ['icon' => 'smart_toy', 'tone' => 'accent', 'label' => 'Robotika'],
            ],
            [
                'code' => 'LAB-TS-02',
                'name' => 'Lab Struktur & Material',
                'slug' => 'lab-struktur-material',
                'description' => 'Universal Testing Machine 1000 kN, mesin uji getar, dan peralatan karakterisasi material.',
                'location' => 'Gedung C Lt. 1',
                'capacity' => 25,
                'program' => 'Teknik Sipil',
                'status' => 'Dipakai',
                'media' => ['icon' => 'engineering', 'tone' => 'surface', 'label' => 'Material'],
            ],
            [
                'code' => 'LAB-TE-07',
                'name' => 'Lab Energi Terbarukan',
                'slug' => 'lab-energi-terbarukan',
                'description' => 'Emulator panel surya, sistem penyimpanan baterai, dan mikro-grid untuk riset transisi energi.',
                'location' => 'Gedung B Lt. 4',
                'capacity' => 24,
                'program' => 'Teknik Elektro',
                'status' => 'Tersedia',
                'media' => ['icon' => 'bolt', 'tone' => 'success', 'label' => 'Energi'],
            ],
            [
                'code' => 'LAB-TM-03',
                'name' => 'Lab Manufaktur Digital',
                'slug' => 'lab-manufaktur-digital',
                'description' => 'Mesin CNC, printer 3D metal-polymer, dan lini perakitan fleksibel untuk prototipe produk.',
                'location' => 'Gedung D Lt. 1',
                'capacity' => 32,
                'program' => 'Teknik Mesin',
                'status' => 'Dipakai',
                'media' => ['icon' => 'precision_manufacturing', 'tone' => 'primary', 'label' => 'Manufaktur'],
            ],
            [
                'code' => 'STD-AR-01',
                'name' => 'Studio Arsitektur & Kota',
                'slug' => 'studio-arsitektur-kota',
                'description' => 'Ruang kerja desain, maket digital, dan perangkat BIM untuk perancangan kota tropis adaptif.',
                'location' => 'Gedung E Lt. 2',
                'capacity' => 36,
                'program' => 'Arsitektur',
                'status' => 'Tersedia',
                'media' => ['icon' => 'domain', 'tone' => 'surface', 'label' => 'Studio'],
            ],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    protected function posts(): array
    {
        return [
            [
                'title' => 'Tim Robotika FT Raih Juara 1 Kontes Robot Otonom Nasional',
                'slug' => 'tim-robotika-ft-raih-juara-1-kontes-robot-otonom-nasional',
                'category' => 'Prestasi',
                'excerpt' => 'Inovasi navigasi berbasis LiDAR membawa delegasi FT Nusantara mengungguli 42 perguruan tinggi.',
                'published_at' => CarbonImmutable::parse('2026-12-14'),
                'author' => 'Humas Fakultas Teknik',
                'media' => ['icon' => 'smart_toy', 'tone' => 'accent', 'label' => 'Robotika'],
                'content' => $this->articleBody(
                    'Tim robotika Fakultas Teknik berhasil meraih juara pertama pada Kontes Robot Otonom Nasional 2026. Robot karya mahasiswa dirancang untuk menavigasi lintasan dinamis menggunakan kombinasi LiDAR, kamera stereo, dan algoritma pengambilan keputusan berbasis pembelajaran mesin.',
                    'sistem robotika otonom',
                ),
            ],
            [
                'title' => 'Penandatanganan MoU Riset Baterai Kendaraan Listrik Bersama PT Energi Nusantara',
                'slug' => 'penandatanganan-mou-riset-baterai-kendaraan-listrik',
                'category' => 'Kerja Sama',
                'excerpt' => 'Kemitraan mencakup hibah alat uji baterai dan program magang riset bagi mahasiswa tingkat akhir.',
                'published_at' => CarbonImmutable::parse('2026-12-10'),
                'author' => 'Kantor Kerja Sama',
                'media' => ['icon' => 'hub', 'tone' => 'primary', 'label' => 'Kerja Sama'],
                'content' => $this->articleBody(
                    'Fakultas Teknik menandatangani nota kesepahaman dengan PT Energi Nusantara untuk pengembangan baterai kendaraan listrik. Kerja sama ini mencakup penggunaan bersama peralatan uji, pendanaan riset terapan, serta magang bagi mahasiswa semester akhir.',
                    'teknologi penyimpanan energi',
                ),
            ],
            [
                'title' => 'Simposium Infrastruktur Hijau 2026 Hadirkan Pakar Teknik Sipil Asia Tenggara',
                'slug' => 'simposium-infrastruktur-hijau-2026',
                'category' => 'Akademik',
                'excerpt' => 'Lebih dari 300 peserta membahas material beton rendah karbon dan mitigasi risiko banjir perkotaan.',
                'published_at' => CarbonImmutable::parse('2026-12-08'),
                'author' => 'Panitia Simposium',
                'media' => ['icon' => 'architecture', 'tone' => 'success', 'label' => 'Simposium'],
                'content' => $this->articleBody(
                    'Simposium Infrastruktur Hijau 2026 mempertemukan akademisi, perencana kota, dan praktisi konstruksi dari lima negara. Diskusi utama menyoroti material beton rendah karbon, desain drainase perkotaan, serta pembiayaan proyek infrastruktur berketahanan iklim.',
                    'infrastruktur berkelanjutan',
                ),
            ],
            [
                'title' => 'Laboratorium AI Terpadu FT Mulai Beroperasi Januari 2027',
                'slug' => 'laboratorium-ai-terpadu-mulai-beroperasi',
                'category' => 'Fasilitas',
                'excerpt' => 'Fasilitas baru menyatukan komputasi GPU, ruang kolaborasi, dan perangkat akuisisi data lintas prodi.',
                'published_at' => CarbonImmutable::parse('2026-12-05'),
                'author' => 'Humas Fakultas Teknik',
                'media' => ['icon' => 'dns', 'tone' => 'primary', 'label' => 'Laboratorium'],
                'content' => $this->articleBody(
                    'Laboratorium AI Terpadu akan mulai beroperasi pada Januari 2027. Fasilitas ini menyatukan klaster GPU, ruang kolaborasi, dan perangkat akuisisi data yang dapat dipakai bersama oleh mahasiswa dan dosen dari seluruh program studi.',
                    'kecerdasan artifisial terapan',
                ),
            ],
            [
                'title' => 'Workshop IoT: Merancang Sensor Hemat Energi untuk Smart Campus',
                'slug' => 'workshop-iot-sensor-hemat-energi',
                'category' => 'Akademik',
                'excerpt' => 'Mahasiswa belajar merakit sensor LoRa, mengelola data, dan mengevaluasi konsumsi daya perangkat.',
                'published_at' => CarbonImmutable::parse('2026-12-02'),
                'author' => 'Lab Elektronika',
                'media' => ['icon' => 'bolt', 'tone' => 'accent', 'label' => 'Workshop'],
                'content' => $this->articleBody(
                    'Workshop IoT selama dua hari diikuti 60 mahasiswa dari berbagai program studi. Peserta merakit sensor berbasis LoRa, membangun dasbor pemantauan, dan mengevaluasi konsumsi daya untuk kebutuhan kampus pintar.',
                    'internet of things',
                ),
            ],
            [
                'title' => 'FT Nusantara Jalin Kerja Sama dengan Klaster Manufaktur Digital',
                'slug' => 'kerja-sama-klaster-manufaktur-digital',
                'category' => 'Kerja Sama',
                'excerpt' => 'Program magang bersertifikat dan sertifikasi CNC diperluas untuk mahasiswa Teknik Mesin dan Industri.',
                'published_at' => CarbonImmutable::parse('2026-11-28'),
                'author' => 'Kantor Kerja Sama',
                'media' => ['icon' => 'precision_manufacturing', 'tone' => 'surface', 'label' => 'Industri'],
                'content' => $this->articleBody(
                    'Fakultas Teknik menjalin kerja sama dengan klaster manufaktur digital untuk memperluas program magang bersertifikat. Mahasiswa akan memperoleh pelatihan CNC, kontrol kualitas, dan manajemen produksi langsung di lini industri.',
                    'manufaktur digital',
                ),
            ],
            [
                'title' => 'Pengabdian Masyarakat: Desa Binaan Kini Memakai Penerangan Surya',
                'slug' => 'pengabdian-masyarakat-desa-binaan-penerangan-surya',
                'category' => 'Pengabdian',
                'excerpt' => 'Dosen dan mahasiswa memasang lima titik penerangan surya serta pelatihan perawatan bagi warga.',
                'published_at' => CarbonImmutable::parse('2026-11-22'),
                'author' => 'Tim Pengabdian FT',
                'media' => ['icon' => 'bolt', 'tone' => 'success', 'label' => 'Pengabdian'],
                'content' => $this->articleBody(
                    'Tim pengabdian Fakultas Teknik memasang lima titik penerangan surya di desa binaan. Warga juga mendapatkan pelatihan perawatan panel, penggantian baterai, dan pencatatan konsumsi energi secara mandiri.',
                    'energi terbarukan berbasis masyarakat',
                ),
            ],
            [
                'title' => 'Mahasiswa Arsitektur FT Juara Desain Jembatan Pejalan Kaki Ramah Lingkungan',
                'slug' => 'mahasiswa-arsitektur-juara-desain-jembatan-pejalan-kaki',
                'category' => 'Prestasi',
                'excerpt' => 'Konsep jembatan bambu hibrida dinilai paling siap diterapkan pada kawasan sungai perkotaan.',
                'published_at' => CarbonImmutable::parse('2026-11-15'),
                'author' => 'Humas Fakultas Teknik',
                'media' => ['icon' => 'architecture', 'tone' => 'accent', 'label' => 'Prestasi'],
                'content' => $this->articleBody(
                    'Tim mahasiswa Arsitektur meraih juara pada kompetisi desain jembatan pejalan kaki ramah lingkungan. Karya mereka memadukan bambu hibrida, sambungan baja daur ulang, dan sistem peneduh pasif yang cocok untuk kawasan sungai perkotaan.',
                    'desain struktur berkelanjutan',
                ),
            ],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    protected function announcements(): array
    {
        return [
            [
                'title' => 'Jadwal Pemeliharaan Lab Komputasi Selama Libur Semester',
                'category' => 'Penting',
                'excerpt' => 'Pemeliharaan server dan GPU berlangsung 26–30 Desember 2026.',
                'published_at' => CarbonImmutable::parse('2026-12-20'),
            ],
            [
                'title' => 'Pendaftaran Asisten Praktikum Semester Genap 2026/2027',
                'category' => 'Akademik',
                'excerpt' => 'Batas akhir pendaftaran 9 Januari 2027 melalui portal akademik.',
                'published_at' => CarbonImmutable::parse('2026-12-16'),
            ],
            [
                'title' => 'Hibah Riset Tugas Akhir Mahasiswa Teknik Angkatan 2023',
                'category' => 'Beasiswa',
                'excerpt' => 'Program hibah Rp10 juta per tim untuk prototipe teknologi tepat guna.',
                'published_at' => CarbonImmutable::parse('2026-12-12'),
            ],
            [
                'title' => 'Perubahan Jam Layanan Administrasi Akademik',
                'category' => 'Umum',
                'excerpt' => 'Layanan dibuka Senin–Jumat, 08.00–15.30 WIB selama masa ujian.',
                'published_at' => CarbonImmutable::parse('2026-12-05'),
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    protected function facultyProfile(): array
    {
        return [
            'dean_name' => 'Prof. Dr. Ir. Hendra Wijaya, M.T.',
            'dean_role' => 'Dekan Fakultas Teknik Periode 2024–2028',
            'dean_initials' => 'HW',
            'welcome_title' => 'Mempersiapkan Talenta Rekayasa yang Adaptif dan Berintegritas',
            'welcome_quote' => 'Selamat datang di portal resmi Fakultas Teknik. Di tengah percepatan transformasi industri dan transisi energi bersih, kami terus memperkuat ekosistem riset terapan serta keterbukaan laboratorium bagi seluruh sivitas akademika dan mitra industri.',
            'welcome_paragraphs' => [
                'Melalui portal ini, mahasiswa dan dosen dapat menemukan agenda akademik, capaian riset, serta informasi ruang dan peralatan laboratorium secara transparan dan terpadu.',
                'Kami percaya bahwa pendidikan teknik yang baik memadukan ketelitian ilmiah, kepekaan sosial, dan keberanian untuk mencoba. Mari bersama membangun solusi yang bermanfaat bagi masyarakat.',
            ],
            'vision' => 'Menjadi Fakultas Teknik rujukan nasional yang unggul dalam pendidikan rekayasa, inovasi teknologi berkelanjutan, dan hilirisasi riset berbasis industri pada tahun 2030.',
            'missions' => [
                'Menyelenggarakan pendidikan tinggi teknik berkualitas berbasis capaian (OBE) sesuai standar industri global.',
                'Mengembangkan riset terapan unggulan di bidang energi terbarukan, infrastruktur cerdas, dan otomasi industri.',
                'Memperkuat kemitraan strategis dengan industri, pemerintah, dan perguruan tinggi internasional melalui magang dan riset bersama.',
                'Menerapkan tata kelola laboratorium dan layanan akademik yang transparan, aman, serta berbasis sistem digital.',
            ],
            'history' => [
                'Fakultas Teknik Universitas Nusantara berdiri pada 1987 dengan dua program studi awal. Kini fakultas menaungi enam program studi sarjana, tiga program magister, dan satu program profesi arsitektur.',
                'Dengan 28 laboratorium dan studio, fakultas aktif menjalankan tridarma melalui pembelajaran berbasis proyek, riset kolaboratif, serta pengabdian kepada masyarakat di berbagai wilayah Indonesia.',
            ],
            'stats' => [
                ['value' => '6', 'label' => 'Program Studi'],
                ['value' => '28', 'label' => 'Laboratorium & Studio'],
                ['value' => '4.200+', 'label' => 'Mahasiswa Aktif'],
                ['value' => '120+', 'label' => 'Dosen & Peneliti'],
            ],
            'accreditations' => [
                ['label' => 'Institusi', 'value' => 'Akreditasi Unggul & IABEE'],
                ['label' => 'Sarjana', 'value' => '6 Program Studi Terakreditasi'],
                ['label' => 'Pascasarjana', 'value' => '3 Program Magister'],
            ],
            'leaders' => [
                ['name' => 'Prof. Dr. Ir. Hendra Wijaya, M.T.', 'role' => 'Dekan', 'initials' => 'HW'],
                ['name' => 'Dr. Ratna Kusuma, S.T., M.T.', 'role' => 'Wakil Dekan I — Akademik', 'initials' => 'RK'],
                ['name' => 'Ir. Bima Saputra, M.Eng., Ph.D.', 'role' => 'Wakil Dekan II — Sumber Daya', 'initials' => 'BS'],
                ['name' => 'Dr. Larasati Dewi, S.T., M.Sc.', 'role' => 'Wakil Dekan III — Kemahasiswaan', 'initials' => 'LD'],
            ],
            'contact' => [
                'address' => 'Jl. Prof. Dr. Ir. Soetami No. 12, Kampus Terpadu Teknik, Kota Bandung 40352, Jawa Barat',
                'email' => 'dekanat@ft.univ-nusantara.ac.id',
                'phone' => '(022) 250-4128',
                'hours' => 'Senin–Jumat, 08.00–16.00 WIB',
            ],
        ];
    }

    /**
     * Isi artikel contoh yang dipakai ulang oleh halaman daftar dan detail berita.
     *
     * @return array<int, array<string, mixed>>
     */
    protected function articleBody(string $opening, string $focus): array
    {
        return [
            ['type' => 'paragraph', 'text' => $opening],
            [
                'type' => 'paragraph',
                'text' => "Kegiatan ini memperkuat arah pengembangan {$focus} di lingkungan Fakultas Teknik Universitas Nusantara. Kolaborasi antara dosen, mahasiswa, dan mitra industri menjadi kunci agar hasil riset dapat langsung diterapkan di lapangan.",
            ],
            ['type' => 'heading', 'text' => 'Kolaborasi lintas disiplin'],
            [
                'type' => 'paragraph',
                'text' => 'Tim yang terlibat berasal dari beberapa program studi sehingga proses perancangan, pengujian, dan evaluasi berjalan lebih menyeluruh. Laboratorium fakultas dimanfaatkan sebagai ruang eksperimen sekaligus tempat pendampingan bagi mahasiswa yang ingin mendalami topik ini.',
            ],
            [
                'type' => 'quote',
                'text' => 'Riset terapan harus menjawab persoalan nyata. Mahasiswa kami dilibatkan sejak perumusan masalah agar pengalaman belajar mereka utuh dan bermakna.',
            ],
            ['type' => 'heading', 'text' => 'Dampak bagi mahasiswa'],
            [
                'type' => 'list',
                'items' => [
                    'Keterlibatan langsung dalam proyek bersama dosen dan mitra.',
                    'Akses penggunaan peralatan laboratorium sesuai prosedur keselamatan.',
                    'Kesempatan magang dan pengembangan portofolio profesional.',
                ],
            ],
            [
                'type' => 'paragraph',
                'text' => 'Informasi kegiatan lanjutan akan diumumkan melalui portal fakultas. Mahasiswa yang tertarik dapat menghubungi koordinator program studi masing-masing untuk mengetahui jadwal pendampingan.',
            ],
        ];
    }
}
