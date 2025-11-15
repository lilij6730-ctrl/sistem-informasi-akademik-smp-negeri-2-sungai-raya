<?php

namespace App\Http\Requests\AcademicYear;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAcademicYearRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'year' => [
                'required',
                'string',
                'regex:/^\d{4}\/\d{4}$/',
            ],
            'semester' => ['required', Rule::in(['Ganjil', 'Genap'])],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($v) {
            $year = $this->input('year');
            $semester = $this->input('semester');
            $routeParam = $this->route('academic_year');
            $id = is_object($routeParam) ? ($routeParam->id ?? null) : (int) $routeParam;
            if ($year && $semester) {
                $exists = \App\Models\AcademicYear::where('year', $year)
                    ->where('semester', $semester)
                    ->where('id', '!=', $id)
                    ->exists();
                if ($exists) {
                    $v->errors()->add('year', 'Kombinasi tahun ajaran dan semester sudah ada.');
                }
            }
        });
    }

    public function messages(): array
    {
        return [
            'year.required' => 'Tahun ajaran wajib diisi.',
            'year.string' => 'Tahun ajaran harus berupa teks.',
            'year.regex' => 'Format tahun ajaran tidak valid. Contoh: 2025/2026.',
            'semester.required' => 'Semester wajib dipilih.',
            'semester.in' => 'Semester harus Ganjil atau Genap.',
            'is_active.boolean' => 'Status aktif tidak valid.',
        ];
    }
}
