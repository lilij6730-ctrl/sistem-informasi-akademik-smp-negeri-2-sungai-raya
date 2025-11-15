<?php

namespace App\Http\Requests\Promotion;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;

class ProcessGraduationRequest extends FormRequest
{
    /**
     * Use a dedicated error bag so validation messages don't leak
     * into other forms on the same page.
     */
    protected $errorBag = 'graduation';
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'academic_year_id' => ['required', 'integer', 'exists:academic_years,id'],
            'classroom_id' => ['required', 'integer', 'exists:classrooms,id'],
            'student_ids' => ['required', 'array', 'min:1'],
            'student_ids.*' => ['integer', 'exists:students,id'],
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($v) {
            $yearId = (int) $this->input('academic_year_id');
            $classId = (int) $this->input('classroom_id');
            $studentIds = $this->input('student_ids', []);

            // Verify class belongs to year
            $match = DB::table('classrooms')->where('id', $classId)->value('academic_year_id');
            if ($match !== $yearId) {
                $v->errors()->add('classroom_id', 'Kelas tidak sesuai dengan tahun ajarannya.');
            }

            // Verify all students are members of that class in that year
            $count = DB::table('classroom_student')
                ->where('academic_year_id', $yearId)
                ->where('classroom_id', $classId)
                ->whereIn('student_id', $studentIds)
                ->count();
            if ($count !== count($studentIds)) {
                $v->errors()->add('student_ids', 'Terdapat siswa yang bukan anggota kelas tersebut di tahun ajaran terpilih.');
            }
        });
    }

    public function messages(): array
    {
        return [
            'academic_year_id.required' => 'Tahun ajaran wajib dipilih.',
            'academic_year_id.exists' => 'Tahun ajaran tidak valid.',
            'classroom_id.required' => 'Kelas wajib dipilih.',
            'classroom_id.exists' => 'Kelas tidak valid.',
            'student_ids.required' => 'Pilih minimal satu siswa untuk diluluskan.',
            'student_ids.array' => 'Format daftar siswa tidak valid.',
            'student_ids.min' => 'Pilih minimal satu siswa untuk diluluskan.',
            'student_ids.*.exists' => 'Terdapat siswa yang tidak valid.',
        ];
    }
}
