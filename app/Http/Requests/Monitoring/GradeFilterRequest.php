<?php

namespace App\Http\Requests\Monitoring;

use Illuminate\Foundation\Http\FormRequest;

class GradeFilterRequest extends FormRequest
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
            'type' => ['nullable', 'in:Tugas,Ulangan Harian,UTS,UAS'],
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
            'type.in' => 'Jenis penilaian tidak valid.',
        ];
    }
}
