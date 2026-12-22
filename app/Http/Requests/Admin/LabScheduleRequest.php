<?php

namespace App\Http\Requests\Admin;

use App\Models\LabSchedule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class LabScheduleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'laboratory_id' => ['required', 'integer', 'exists:laboratories,id'],
            'activity' => ['required', 'string', 'max:255'],
            'borrower_name' => ['required', 'string', 'max:255'],
            'date' => ['required', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'status' => ['required', 'string', Rule::in(LabSchedule::STATUSES)],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $current = $this->route('labSchedule');

            $conflict = LabSchedule::query()
                ->where('laboratory_id', $this->input('laboratory_id'))
                ->whereDate('date', $this->input('date'))
                ->where('status', '!=', LabSchedule::STATUS_REJECTED)
                ->where('start_time', '<', $this->input('end_time'))
                ->where('end_time', '>', $this->input('start_time'))
                ->when($current, fn ($query, $schedule) => $query->whereKeyNot($schedule->getKey()))
                ->exists();

            if ($conflict) {
                $validator->errors()->add('start_time', 'Jadwal bentrok dengan peminjaman lain pada laboratorium dan tanggal yang sama.');
            }
        });
    }
}
