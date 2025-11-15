<?php

namespace App\Http\Requests\Attendance;

use App\Models\Schedule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateAttendanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isTeacher() ?? false;
    }

    public function rules(): array
    {
        return [
            'schedule_id' => ['required', 'integer', 'exists:schedules,id'],
            'date' => ['required', 'date'],
            'attendances' => ['required', 'array', 'min:1'],
            'attendances.*.student_id' => ['required', 'integer', 'exists:students,id'],
            'attendances.*.status' => ['required', 'in:Hadir,Sakit,Izin,Alfa'],
            'attendances.*.notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    protected function passedValidation(): void
    {
        $scheduleId = (int) $this->input('schedule_id');
        $date = (string) $this->input('date');
        if ($scheduleId && $date) {
            $schedule = Schedule::find($scheduleId);
            if ($schedule) {
                $map = [0 => 'Minggu', 1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu'];
                $dw = \Carbon\Carbon::parse($date)->dayOfWeek;
                $hari = $map[$dw] ?? null;
                if ($hari && $hari !== $schedule->day_of_week) {
                    $this->validator->errors()->add('date', 'Tanggal tidak sesuai dengan hari pada jadwal (' . $schedule->day_of_week . ').');
                }
            }
        }
    }

    public function attributes(): array
    {
        return [
            'schedule_id' => 'jadwal',
            'date' => 'tanggal',
            'attendances' => 'data absensi',
            'attendances.*.student_id' => 'siswa',
            'attendances.*.status' => 'status kehadiran',
            'attendances.*.notes' => 'catatan',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':Attribute wajib diisi.',
            'integer' => ':Attribute harus berupa angka yang valid.',
            'exists' => ':Attribute tidak ditemukan.',
            'date' => ':Attribute tidak valid.',
            'in' => ':Attribute tidak valid.',
            'array' => ':Attribute harus berupa daftar.',
            'min' => ':Attribute minimal :min item.',
            'max' => ':Attribute maksimal :max karakter.',
        ];
    }
}
