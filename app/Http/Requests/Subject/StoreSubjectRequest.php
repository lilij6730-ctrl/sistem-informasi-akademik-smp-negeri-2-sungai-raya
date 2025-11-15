<?php

namespace App\Http\Requests\Subject;

use Illuminate\Foundation\Http\FormRequest;

class StoreSubjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50', 'unique:subjects,code'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama mata pelajaran wajib diisi.',
            'name.string' => 'Nama mata pelajaran harus berupa teks.',
            'name.max' => 'Nama mata pelajaran maksimal :max karakter.',
            'code.required' => 'Kode mata pelajaran wajib diisi.',
            'code.string' => 'Kode mata pelajaran harus berupa teks.',
            'code.max' => 'Kode mata pelajaran maksimal :max karakter.',
            'code.unique' => 'Kode mata pelajaran sudah digunakan.',
        ];
    }
}
