<?php

namespace App\Http\Requests\Classroom;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class StoreClassroomRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'academic_year_id' => ['required', 'integer', 'exists:academic_years,id'],
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('classrooms', 'name')->where(fn($q) => $q->where('academic_year_id', $this->input('academic_year_id'))),
            ],
            'teacher_id' => ['nullable', 'integer', 'exists:teachers,id'],
            'student_ids' => ['nullable', 'array'],
            'student_ids.*' => ['integer', 'exists:students,id'],
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($v) {
            $yearId = (int) $this->input('academic_year_id');
            $teacherId = $this->input('teacher_id');
            if ($teacherId !== null && $teacherId !== '') {
                $teacherId = (int) $teacherId;
                $exists = DB::table('classrooms')
                    ->where('academic_year_id', $yearId)
                    ->where('teacher_id', $teacherId)
                    ->exists();
                if ($exists) {
                    $v->errors()->add('teacher_id', 'Guru tersebut sudah menjadi wali kelas pada tahun ajaran ini.');
                }
            }

            $studentIds = $this->input('student_ids', []);
            if (is_array($studentIds) && count($studentIds) > 0) {
                // Disallow Alumni students to be assigned
                $alumniIds = DB::table('students')
                    ->whereIn('id', $studentIds)
                    ->where('status', 'Alumni')
                    ->pluck('id')
                    ->all();
                if (!empty($alumniIds)) {
                    $v->errors()->add('student_ids', 'Tidak dapat menambahkan siswa berstatus Alumni ke dalam kelas.');
                }

                $conflicts = DB::table('classroom_student')
                    ->where('academic_year_id', $yearId)
                    ->whereIn('student_id', $studentIds)
                    ->pluck('student_id')
                    ->all();
                if (!empty($conflicts)) {
                    $v->errors()->add('student_ids', 'Beberapa siswa sudah terdaftar di kelas lain pada tahun ajaran ini.');
                }
            }
        });
    }

    public function messages(): array
    {
        return [
            'academic_year_id.required' => 'Tahun ajaran wajib dipilih.',
            'academic_year_id.exists' => 'Tahun ajaran tidak ditemukan.',
            'name.required' => 'Nama kelas wajib diisi.',
            'name.string' => 'Nama kelas harus berupa teks.',
            'name.max' => 'Nama kelas maksimal :max karakter.',
            'name.unique' => 'Nama kelas sudah digunakan pada tahun ajaran tersebut.',
            'teacher_id.exists' => 'Guru (wali kelas) tidak valid.',
            'student_ids.array' => 'Daftar siswa tidak valid.',
            'student_ids.*.exists' => 'Terdapat siswa yang tidak valid.',
        ];
    }
}
