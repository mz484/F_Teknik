<?php

namespace App\Models;

use Database\Factories\LaboratoryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

#[Fillable(['study_program_id', 'name', 'slug', 'location', 'capacity', 'head_name', 'description', 'image_path'])]
class Laboratory extends Model
{
    /** @use HasFactory<LaboratoryFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'capacity' => 'integer',
        ];
    }

    public function studyProgram(): BelongsTo
    {
        return $this->belongsTo(StudyProgram::class);
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(LabSchedule::class);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function labCode(): string
    {
        $program = Str::upper(Str::of($this->studyProgram?->name ?? 'LAB')->replaceMatches('/[^A-Za-z\s]/', '')->explode(' ')->map(fn ($word) => Str::substr($word, 0, 1))->take(2)->implode(''));
        $number = str_pad((string) $this->id, 2, '0', STR_PAD_LEFT);

        return "LAB-{$program}-{$number}";
    }

    public function availabilityStatus(): string
    {
        $hasOngoing = $this->schedules()
            ->whereDate('date', Carbon::today())
            ->where('status', LabSchedule::STATUS_ONGOING)
            ->exists();

        if ($hasOngoing) {
            return 'Dipakai';
        }

        $hasMaintenance = $this->schedules()
            ->whereDate('date', Carbon::today())
            ->where('status', LabSchedule::STATUS_REJECTED)
            ->whereLike('activity', '%pemeliharaan%')
            ->exists();

        if ($hasMaintenance) {
            return 'Pemeliharaan';
        }

        return 'Tersedia';
    }

    public function availabilityBadgeVariant(): string
    {
        return match ($this->availabilityStatus()) {
            'Dipakai' => 'warning',
            'Pemeliharaan' => 'accent',
            default => 'success',
        };
    }

    public function displayImage(): ?string
    {
        if ($this->image_path) {
            return $this->image_path;
        }

        $name = Str::lower($this->name.' '.$this->slug);

        return match (true) {
            str_contains($name, 'komputasi') || str_contains($name, 'jaringan') || str_contains($name, 'keamanan') => '/images/design/lab-komputasi-cerdas.jpg',
            str_contains($name, 'robot') || str_contains($name, 'otomasi') || str_contains($name, 'energi') => '/images/design/lab-robotika-otomasi.jpg',
            str_contains($name, 'struktur') || str_contains($name, 'material') || str_contains($name, 'manufaktur') || str_contains($name, 'cnc') => '/images/design/lab-struktur-material.jpg',
            default => '/images/design/detail-lab-komputasi-cerdas.jpg',
        };
    }
}
