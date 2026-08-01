<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BahanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('bahan')?->id_bahan;

        return [
            'nama_bahan' => ['required', 'string', 'max:50', 'unique:bahan_baku,nama_bahan,' . $id . ',id_bahan'],
            'satuan' => ['required', 'string', 'max:20'],
            'id_supplier_utama' => ['nullable', 'integer', 'exists:supplier,id_supplier'],
            'id_supplier_cadangan' => ['nullable', 'integer', 'exists:supplier,id_supplier'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama_bahan.required' => 'Nama bahan wajib diisi.',
            'nama_bahan.unique' => 'Nama bahan sudah ada.',
            'satuan.required' => 'Satuan wajib diisi.',
        ];
    }
}
