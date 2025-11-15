<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

class ParentStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:users,username'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'phone_number' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string'],
            'occupation' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nama',
            'username' => 'username',
            'password' => 'kata sandi',
            'password_confirmation' => 'konfirmasi kata sandi',
            'phone_number' => 'no. hp',
            'address' => 'alamat',
            'occupation' => 'pekerjaan',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'unique' => ':attribute sudah digunakan.',
            'min' => ':attribute minimal :min karakter.',
            'confirmed' => ':attribute tidak sama dengan konfirmasi.',
            'max' => ':attribute maksimal :max karakter.',
        ];
    }
}
