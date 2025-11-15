<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StudentUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $studentId = $this->route('student')?->id;
        $userId = $this->route('student')?->user_id;

        return [
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', Rule::unique('users', 'username')->ignore($userId)],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
            'nisn' => ['required', 'string', 'max:50', Rule::unique('students', 'nisn')->ignore($studentId)],
            'gender' => ['required', 'in:Laki-laki,Perempuan'],
            'address' => ['nullable', 'string'],
            'birth_date' => ['nullable', 'date'],
            'status' => ['required', 'in:Aktif,Alumni,Pindah'],
            'parent_id' => ['nullable', 'exists:parents,id'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nama',
            'username' => 'username',
            'password' => 'kata sandi',
            'password_confirmation' => 'konfirmasi kata sandi',
            'nisn' => 'NISN',
            'gender' => 'jenis kelamin',
            'address' => 'alamat',
            'birth_date' => 'tanggal lahir',
            'status' => 'status',
            'parent_id' => 'orang tua',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'unique' => ':attribute sudah digunakan.',
            'exists' => ':attribute tidak ditemukan.',
            'min' => ':attribute minimal :min karakter.',
            'confirmed' => ':attribute tidak sama dengan konfirmasi.',
            'in' => ':attribute tidak valid.',
            'max' => ':attribute maksimal :max karakter.',
        ];
    }
}
