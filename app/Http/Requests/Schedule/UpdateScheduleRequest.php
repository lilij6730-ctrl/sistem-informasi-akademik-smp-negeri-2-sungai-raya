<?php

namespace App\Http\Requests\Schedule;

use App\Models\Schedule as ScheduleModel;
use App\Rules\NoScheduleOverlap;
use App\Rules\TeacherScheduleAvailable;
use Illuminate\Foundation\Http\FormRequest;

class UpdateScheduleRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $scheduleParam = $this->route('schedule');
        $boundSchedule = $scheduleParam instanceof ScheduleModel ? $scheduleParam : ScheduleModel::find($scheduleParam);

        $normalize = function ($value) {
            if ($value === null) return $value;
            if (!is_string($value)) return $value;
            $v = trim($value);
            if ($v === '') return $v;
            $v = str_replace(['.', '٫', '：', ' '], ':', $v);

            if (preg_match('/^\d{3,4}$/', $v)) {
                $len = strlen($v);
                $h = (int) substr($v, 0, $len - 2);
                $i = (int) substr($v, -2);
                return sprintf('%02d:%02d', $h, $i);
            }

            if (preg_match('/^(\d{1,2}):(\d{1,2})(?::\d{1,2})$/', $v, $m)) {
                $h = (int) $m[1];
                $i = (int) $m[2];
                return sprintf('%02d:%02d', $h, $i);
            }

            if (preg_match('/^(\d{1,2}):(\d{1,2})$/', $v, $m)) {
                $h = (int) $m[1];
                $i = (int) $m[2];
                return sprintf('%02d:%02d', $h, $i);
            }
            return $v;
        };

        $this->merge([
            'start_time' => $normalize($this->input('start_time', $boundSchedule?->start_time)),
            'end_time' => $normalize($this->input('end_time', $boundSchedule?->end_time)),
        ]);
    }

    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $scheduleParam = $this->route('schedule');
        $schedule = $scheduleParam instanceof ScheduleModel ? $scheduleParam : ScheduleModel::find($scheduleParam);
        $ignoreId = $schedule?->id;

        $academicYearId = (int) $this->input('academic_year_id', $schedule?->academic_year_id);
        $classroomId = (int) $this->input('classroom_id', $schedule?->classroom_id);
        $teacherId = (int) $this->input('teacher_id', $schedule?->teacher_id);
        $day = (string) $this->input('day_of_week', $schedule?->day_of_week);
        $start = (string) $this->input('start_time', $schedule?->start_time);
        $end = (string) $this->input('end_time', $schedule?->end_time);

        return [
            'academic_year_id' => ['required', 'integer', 'exists:academic_years,id'],
            'classroom_id' => ['required', 'integer', 'exists:classrooms,id'],
            'subject_id' => ['required', 'integer', 'exists:subjects,id'],
            'teacher_id' => ['required', 'integer', 'exists:teachers,id'],
            'day_of_week' => ['required', 'in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => [
                'required',
                'date_format:H:i',
                'after:start_time',
                new NoScheduleOverlap($academicYearId, $classroomId, $day, $start, $end, $ignoreId),
                new TeacherScheduleAvailable($academicYearId, $teacherId, $day, $start, $end, $ignoreId),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'academic_year_id.required' => 'Tahun ajaran wajib dipilih.',
            'academic_year_id.exists' => 'Tahun ajaran tidak valid.',
            'classroom_id.required' => 'Kelas wajib dipilih.',
            'classroom_id.exists' => 'Kelas tidak valid.',
            'subject_id.required' => 'Mata pelajaran wajib dipilih.',
            'subject_id.exists' => 'Mata pelajaran tidak valid.',
            'teacher_id.required' => 'Guru pengampu wajib dipilih.',
            'teacher_id.exists' => 'Guru tidak valid.',
            'day_of_week.required' => 'Hari wajib dipilih.',
            'day_of_week.in' => 'Hari tidak valid.',
            'start_time.required' => 'Jam mulai wajib diisi.',
            'start_time.date_format' => 'Format jam mulai tidak valid (HH:MM).',
            'end_time.required' => 'Jam selesai wajib diisi.',
            'end_time.date_format' => 'Format jam selesai tidak valid (HH:MM).',
            'end_time.after' => 'Jam selesai harus setelah jam mulai.',
        ];
    }
}
