<?php

namespace Database\Seeders;

use App\Models\Laboratory;
use App\Models\LabSchedule;
use Illuminate\Database\Seeder;

class LabScheduleSeeder extends Seeder
{
    public function run(): void
    {
        $laboratoryIds = Laboratory::query()->pluck('id', 'slug');

        $schedules = [
            ['lab' => 'lab-komputasi-cerdas', 'day' => 1, 'activity' => 'Praktikum Kecerdasan Artifisial', 'borrower' => 'Rina Puspita', 'start' => '08:00', 'end' => '10:30', 'status' => LabSchedule::STATUS_APPROVED],
            ['lab' => 'lab-komputasi-cerdas', 'day' => 1, 'activity' => 'Riset Visi Komputer', 'borrower' => 'Bayu Santoso', 'start' => '13:00', 'end' => '15:30', 'status' => LabSchedule::STATUS_APPROVED],
            ['lab' => 'lab-robotika-otomasi', 'day' => 1, 'activity' => 'Praktikum Sistem Kontrol', 'borrower' => 'Dewi Lestari', 'start' => '10:30', 'end' => '12:00', 'status' => LabSchedule::STATUS_ONGOING],
            ['lab' => 'lab-robotika-otomasi', 'day' => 2, 'activity' => 'Uji Coba Robot Otonom', 'borrower' => 'Tim Robotika FT', 'start' => '15:30', 'end' => '17:00', 'status' => LabSchedule::STATUS_PENDING],
            ['lab' => 'lab-struktur-material', 'day' => 2, 'activity' => 'Praktikum Uji Beton', 'borrower' => 'Andi Prasetya', 'start' => '08:00', 'end' => '10:30', 'status' => LabSchedule::STATUS_APPROVED],
            ['lab' => 'lab-energi-terbarukan', 'day' => 3, 'activity' => 'Praktikum Sistem Fotovoltaik', 'borrower' => 'Citra Ayu', 'start' => '13:00', 'end' => '15:30', 'status' => LabSchedule::STATUS_APPROVED],
            ['lab' => 'lab-manufaktur-digital', 'day' => 3, 'activity' => 'Pelatihan CNC Lanjut', 'borrower' => 'Rudi Hartono', 'start' => '08:00', 'end' => '10:30', 'status' => LabSchedule::STATUS_APPROVED],
            ['lab' => 'studio-arsitektur-kota', 'day' => 4, 'activity' => 'Studio Perancangan Kota', 'borrower' => 'Nabila Rahma', 'start' => '10:30', 'end' => '12:00', 'status' => LabSchedule::STATUS_APPROVED],
            ['lab' => 'lab-ergonomi-sistem-produksi', 'day' => 4, 'activity' => 'Simulasi Lini Produksi', 'borrower' => 'Aditya Kurniawan', 'start' => '15:30', 'end' => '17:00', 'status' => LabSchedule::STATUS_PENDING],
            ['lab' => 'lab-geoteknik-lingkungan', 'day' => 5, 'activity' => 'Praktikum Uji Tanah', 'borrower' => 'Wulan Maharani', 'start' => '08:00', 'end' => '10:30', 'status' => LabSchedule::STATUS_APPROVED],
        ];

        foreach ($schedules as $schedule) {
            $laboratoryId = $laboratoryIds[$schedule['lab']] ?? null;

            if ($laboratoryId === null) {
                continue;
            }

            $date = now()->addDays($schedule['day'])->toDateString();

            LabSchedule::updateOrCreate(
                [
                    'laboratory_id' => $laboratoryId,
                    'date' => $date,
                    'start_time' => $schedule['start'],
                ],
                [
                    'activity' => $schedule['activity'],
                    'borrower_name' => $schedule['borrower'],
                    'end_time' => $schedule['end'],
                    'status' => $schedule['status'],
                ],
            );
        }
    }
}
