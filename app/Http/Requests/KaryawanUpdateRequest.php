<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class KaryawanUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $karyawanId = $this->route('karyawan')?->id_karyawan;

        return [
            'nama_karyawan' => ['required', 'string', 'max:50'],
            'no_telepon' => ['nullable', 'string', 'max:20'],
            'username' => ['required', 'string', 'max:50', Rule::unique('karyawan', 'username')->ignore($karyawanId, 'id_karyawan')],
            'password' => ['nullable', 'string', 'min:6'],
            'jabatan' => ['nullable', 'array'],
            'jabatan.*' => ['integer', 'exists:jabatan,id_jabatan'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama_karyawan.required' => 'Nama karyawan wajib diisi.',
            'username.unique' => 'Username sudah dipakai.',
            'password.min' => 'Password minimal 6 karakter.',
        ];
    }
}
