<?php

namespace App\Http\Requests\Parents\Attendance;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FilterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isParent() ?? false;
    }

    public function rules(): array
    {
        return [
            'student_id' => ['nullable', 'integer', Rule::exists('students', 'id')->where(function ($q) {
                $parentId = $this->user()?->parent?->id;
                if ($parentId) {
                    $q->where('parent_id', $parentId);
                }
            })],
            'academic_year_id' => ['nullable', 'integer', 'exists:academic_years,id'],
            'subject_id' => ['nullable', 'integer', 'exists:subjects,id'],
            'status' => ['nullable', 'in:Hadir,Sakit,Izin,Alfa'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ];
    }

    public function messages(): array
    {
        return [
            'student_id.integer' => 'Siswa tidak valid.',
            'student_id.exists' => 'Siswa tidak ditemukan atau bukan anak Anda.',
            'academic_year_id.integer' => 'Tahun ajaran tidak valid.',
            'academic_year_id.exists' => 'Tahun ajaran tidak ditemukan.',
            'subject_id.integer' => 'Mata pelajaran tidak valid.',
            'subject_id.exists' => 'Mata pelajaran tidak ditemukan.',
            'status.in' => 'Status absensi tidak valid.',
            'date_from.date' => 'Tanggal mulai tidak valid.',
            'date_to.date' => 'Tanggal akhir tidak valid.',
            'date_to.after_or_equal' => 'Tanggal akhir harus setelah atau sama dengan tanggal mulai.',
        ];
    }
}
