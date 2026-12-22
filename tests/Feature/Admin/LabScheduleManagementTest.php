<?php

namespace Tests\Feature\Admin;

use App\Models\Laboratory;
use App\Models\LabSchedule;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LabScheduleManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_a_schedule(): void
    {
        $admin = User::factory()->admin()->create();
        $laboratory = Laboratory::factory()->create();

        $this->actingAs($admin)
            ->post(route('admin.lab-schedules.store'), [
                'laboratory_id' => $laboratory->id,
                'activity' => 'Praktikum Uji Material',
                'borrower_name' => 'Dosen Pengampu',
                'date' => '2027-01-10',
                'start_time' => '08:00',
                'end_time' => '10:00',
                'status' => LabSchedule::STATUS_APPROVED,
            ])
            ->assertRedirect(route('admin.lab-schedules.index'));

        $this->assertDatabaseHas('lab_schedules', [
            'laboratory_id' => $laboratory->id,
            'activity' => 'Praktikum Uji Material',
        ]);
    }

    public function test_overlapping_schedule_is_rejected(): void
    {
        $admin = User::factory()->admin()->create();
        $laboratory = Laboratory::factory()->create();

        LabSchedule::factory()->for($laboratory)->create([
            'date' => '2027-01-10',
            'start_time' => '08:00',
            'end_time' => '10:00',
            'status' => LabSchedule::STATUS_APPROVED,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.lab-schedules.store'), [
                'laboratory_id' => $laboratory->id,
                'activity' => 'Kegiatan Bentrok',
                'borrower_name' => 'Peminjam Lain',
                'date' => '2027-01-10',
                'start_time' => '09:00',
                'end_time' => '11:00',
                'status' => LabSchedule::STATUS_PENDING,
            ])
            ->assertSessionHasErrors('start_time');

        $this->assertDatabaseMissing('lab_schedules', ['activity' => 'Kegiatan Bentrok']);
    }

    public function test_end_time_must_be_after_start_time(): void
    {
        $admin = User::factory()->admin()->create();
        $laboratory = Laboratory::factory()->create();

        $this->actingAs($admin)
            ->post(route('admin.lab-schedules.store'), [
                'laboratory_id' => $laboratory->id,
                'activity' => 'Waktu Terbalik',
                'borrower_name' => 'Peminjam',
                'date' => '2027-01-11',
                'start_time' => '10:00',
                'end_time' => '09:00',
                'status' => LabSchedule::STATUS_PENDING,
            ])
            ->assertSessionHasErrors('end_time');
    }

    public function test_schedule_can_be_filtered_by_laboratory(): void
    {
        $admin = User::factory()->admin()->create();
        $first = Laboratory::factory()->create();
        $second = Laboratory::factory()->create();

        LabSchedule::factory()->for($first)->create(['activity' => 'Kegiatan Lab Pertama']);
        LabSchedule::factory()->for($second)->create(['activity' => 'Kegiatan Lab Kedua']);

        $this->actingAs($admin)
            ->get(route('admin.lab-schedules.index', ['laboratory_id' => $first->id]))
            ->assertOk()
            ->assertSee('Kegiatan Lab Pertama')
            ->assertDontSee('Kegiatan Lab Kedua');
    }
}
