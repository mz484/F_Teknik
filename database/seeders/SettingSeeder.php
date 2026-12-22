<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            'sambutan' => 'Selamat datang di portal resmi Fakultas Teknik. Di tengah percepatan transformasi industri dan transisi energi bersih, kami terus memperkuat ekosistem riset terapan serta keterbukaan laboratorium bagi seluruh sivitas akademika dan mitra industri.',
            'visi' => 'Menjadi Fakultas Teknik rujukan nasional yang unggul dalam pendidikan rekayasa, inovasi teknologi berkelanjutan, dan hilirisasi riset berbasis industri pada tahun 2030.',
            'misi' => implode("\n", [
                'Menyelenggarakan pendidikan tinggi teknik berkualitas berbasis capaian (OBE) sesuai standar industri global.',
                'Mengembangkan riset terapan unggulan di bidang energi terbarukan, infrastruktur cerdas, dan otomasi industri.',
                'Memperkuat kemitraan strategis dengan industri, pemerintah, dan perguruan tinggi internasional.',
                'Menerapkan tata kelola laboratorium dan layanan akademik yang transparan, aman, serta berbasis sistem digital.',
            ]),
        ];

        foreach ($settings as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
