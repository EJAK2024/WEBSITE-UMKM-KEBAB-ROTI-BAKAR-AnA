<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KaryawanStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_karyawan' => ['required', 'string', 'max:50'],
            'no_telepon' => ['nullable', 'string', 'max:20'],
            'username' => ['required', 'string', 'max:50', 'unique:karyawan,username'],
            'password' => ['required', 'string', 'min:6'],
            'jabatan' => ['nullable', 'array'],
            'jabatan.*' => ['integer', 'exists:jabatan,id_jabatan'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama_karyawan.required' => 'Nama karyawan wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah dipakai.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
        ];
    }
}
