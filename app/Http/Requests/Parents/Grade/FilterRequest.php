<?php

namespace App\Http\Requests\Parents\Grade;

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
            'academic_year_id' => ['nullable', 'integer', 'exists:academic_years,id'],
            'subject_id' => ['nullable', 'integer', 'exists:subjects,id'],
            'student_id' => ['nullable', 'integer', Rule::exists('students', 'id')->where(function ($q) {
                $parentId = $this->user()?->parent?->id;
                if ($parentId) {
                    $q->where('parent_id', $parentId);
                }
            })],
        ];
    }

    public function messages(): array
    {
        return [
            'academic_year_id.integer' => 'Tahun ajaran tidak valid.',
            'academic_year_id.exists' => 'Tahun ajaran tidak ditemukan.',
            'subject_id.integer' => 'Mata pelajaran tidak valid.',
            'subject_id.exists' => 'Mata pelajaran tidak ditemukan.',
            'student_id.integer' => 'Siswa tidak valid.',
            'student_id.exists' => 'Siswa tidak ditemukan atau bukan anak Anda.',
        ];
    }
}
