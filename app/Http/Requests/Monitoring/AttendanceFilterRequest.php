<?php

namespace App\Http\Requests\Monitoring;

use Illuminate\Foundation\Http\FormRequest;

class AttendanceFilterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    public function rules(): array
    {
        return [
            'academic_year_id' => ['nullable', 'integer', 'exists:academic_years,id'],
            'subject_id' => ['nullable', 'integer', 'exists:subjects,id'],
            'teacher_id' => ['nullable', 'integer', 'exists:teachers,id'],
            'classroom_id' => ['nullable', 'integer', 'exists:classrooms,id'],
            'status' => ['nullable', 'in:Hadir,Sakit,Izin,Alfa'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ];
    }

    public function messages(): array
    {
        return [
            'academic_year_id.integer' => 'Tahun ajaran tidak valid.',
            'academic_year_id.exists' => 'Tahun ajaran tidak ditemukan.',
            'subject_id.integer' => 'Mata pelajaran tidak valid.',
            'subject_id.exists' => 'Mata pelajaran tidak ditemukan.',
            'teacher_id.integer' => 'Guru tidak valid.',
            'teacher_id.exists' => 'Guru tidak ditemukan.',
            'classroom_id.integer' => 'Kelas tidak valid.',
            'classroom_id.exists' => 'Kelas tidak ditemukan.',
            'status.in' => 'Status absensi tidak valid.',
            'date_from.date' => 'Tanggal mulai tidak valid.',
            'date_to.date' => 'Tanggal akhir tidak valid.',
            'date_to.after_or_equal' => 'Tanggal akhir harus setelah atau sama dengan tanggal mulai.',
        ];
    }
}
