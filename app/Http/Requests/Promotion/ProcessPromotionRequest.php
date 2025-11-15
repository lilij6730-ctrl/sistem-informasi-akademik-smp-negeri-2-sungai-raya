<?php

namespace App\Http\Requests\Promotion;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;

class ProcessPromotionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'from_academic_year_id' => ['required', 'integer', 'exists:academic_years,id'],
            'from_classroom_id' => ['required', 'integer', 'exists:classrooms,id'],
            'to_academic_year_id' => ['required', 'integer', 'exists:academic_years,id', 'different:from_academic_year_id'],
            'to_classroom_id' => ['required', 'integer', 'exists:classrooms,id'],
            'student_ids' => ['nullable', 'array'],
            'student_ids.*' => ['integer', 'exists:students,id'],
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($v) {
            $fromYear = (int) $this->input('from_academic_year_id');
            $toYear = (int) $this->input('to_academic_year_id');
            $fromClass = (int) $this->input('from_classroom_id');
            $toClass = (int) $this->input('to_classroom_id');

            // Validate classroom-year binding
            $fromMatch = DB::table('classrooms')->where('id', $fromClass)->value('academic_year_id');
            if ($fromMatch !== $fromYear) {
                $v->errors()->add('from_classroom_id', 'Kelas asal tidak sesuai dengan tahun ajarannya.');
            }
            $toMatch = DB::table('classrooms')->where('id', $toClass)->value('academic_year_id');
            if ($toMatch !== $toYear) {
                $v->errors()->add('to_classroom_id', 'Kelas tujuan tidak sesuai dengan tahun ajarannya.');
            }

            // Ensure source has students in that year/class
            $sourceCount = DB::table('classroom_student')
                ->where('academic_year_id', $fromYear)
                ->where('classroom_id', $fromClass)
                ->count();
            if ($sourceCount === 0) {
                $v->errors()->add('from_classroom_id', 'Tidak ada siswa pada kelas asal di tahun ajaran tersebut.');
            }

            // If identical mapping (same year and same class), reject explicitly
            if ($fromYear === $toYear && $fromClass === $toClass) {
                $v->errors()->add('to_classroom_id', 'Kelas tujuan tidak boleh sama dengan kelas asal pada tahun ajaran yang sama.');
            }

            // Build students set: selected or all from source
            $selected = $this->input('student_ids', []);
            if (is_array($selected) && count($selected) > 0) {
                // Ensure selected are members of source class/year
                $countSelectedInSource = DB::table('classroom_student')
                    ->where('academic_year_id', $fromYear)
                    ->where('classroom_id', $fromClass)
                    ->whereIn('student_id', $selected)
                    ->count();
                if ($countSelectedInSource !== count($selected)) {
                    $v->errors()->add('student_ids', 'Terdapat siswa yang bukan anggota kelas asal.');
                }
                $studentIds = $selected;
            } else {
                $studentIds = DB::table('classroom_student')
                    ->where('academic_year_id', $fromYear)
                    ->where('classroom_id', $fromClass)
                    ->pluck('student_id')
                    ->all();
            }

            // Previously: conflict check in target year. Now allowed since promotion will move/update target mapping.
        });
    }

    public function messages(): array
    {
        return [
            'from_academic_year_id.required' => 'Tahun ajaran asal wajib dipilih.',
            'from_academic_year_id.exists' => 'Tahun ajaran asal tidak valid.',
            'from_classroom_id.required' => 'Kelas asal wajib dipilih.',
            'from_classroom_id.exists' => 'Kelas asal tidak valid.',
            'to_academic_year_id.required' => 'Tahun ajaran tujuan wajib dipilih.',
            'to_academic_year_id.exists' => 'Tahun ajaran tujuan tidak valid.',
            'to_academic_year_id.different' => 'Tahun ajaran tujuan harus berbeda dari tahun ajaran asal.',
            'to_classroom_id.required' => 'Kelas tujuan wajib dipilih.',
            'to_classroom_id.exists' => 'Kelas tujuan tidak valid.',
            'student_ids.array' => 'Format daftar siswa tidak valid.',
            'student_ids.*.exists' => 'Terdapat siswa yang tidak valid.',
        ];
    }
}
