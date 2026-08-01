<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class JabatanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('jabatan')?->id_jabatan;

        return [
            'nama_jabatan' => ['required', 'string', 'max:30', 'unique:jabatan,nama_jabatan,' . $id . ',id_jabatan'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama_jabatan.required' => 'Nama jabatan wajib diisi.',
            'nama_jabatan.unique' => 'Nama jabatan sudah ada.',
        ];
    }
}
