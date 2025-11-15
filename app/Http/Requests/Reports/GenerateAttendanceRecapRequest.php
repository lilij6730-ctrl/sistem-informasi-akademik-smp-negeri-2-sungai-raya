<?php

namespace App\Http\Requests\Reports;

use Illuminate\Foundation\Http\FormRequest;

class GenerateAttendanceRecapRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    public function rules(): array
    {
        return [
            'classroom_id' => ['required', 'integer', 'exists:classrooms,id'],
            'academic_year_id' => ['required', 'integer', 'exists:academic_years,id'],
            'month' => ['required', 'integer', 'between:1,12'],
            'year' => ['required', 'integer', 'min:2000'],
        ];
    }

    public function attributes(): array
    {
        return [
            'classroom_id' => 'kelas',
            'academic_year_id' => 'tahun ajaran',
            'month' => 'bulan',
            'year' => 'tahun',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'integer' => ':attribute harus berupa angka.',
            'exists' => ':attribute tidak ditemukan.',
            'between' => ':attribute harus di antara :min dan :max.',
            'min' => ':attribute minimal :min.',
        ];
    }
}
