<?php

namespace App\Http\Requests\Announcement;

use App\Models\Announcement;
use App\Rules\TeacherOwnsClassroomInYear;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TeacherUpdateAnnouncementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isTeacher() ?? false;
    }

    public function rules(): array
    {
        $teacherId = (int)($this->user()?->teacher?->id);
        $academicYearId = $this->integer('academic_year_id') ?: null;

        return [
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'target_role' => ['required', Rule::in([
                Announcement::TARGET_STUDENT,
                Announcement::TARGET_PARENT,
                Announcement::TARGET_ALL,
            ])],
            'academic_year_id' => ['nullable', 'exists:academic_years,id'],
            'classroom_id' => [
                'nullable',
                'exists:classrooms,id',
                new TeacherOwnsClassroomInYear($teacherId, $academicYearId),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul pengumuman wajib diisi.',
            'title.string' => 'Judul pengumuman harus berupa teks.',
            'title.max' => 'Judul pengumuman maksimal :max karakter.',
            'content.required' => 'Isi pengumuman wajib diisi.',
            'content.string' => 'Isi pengumuman harus berupa teks.',
            'target_role.required' => 'Target pengumuman wajib dipilih.',
            'target_role.in' => 'Target pengumuman tidak valid.',
            'academic_year_id.exists' => 'Tahun ajaran tidak ditemukan.',
            'classroom_id.exists' => 'Kelas tidak ditemukan.',
        ];
    }
}
