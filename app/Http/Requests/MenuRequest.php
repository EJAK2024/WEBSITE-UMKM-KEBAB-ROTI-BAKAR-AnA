<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MenuRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_menu' => ['required', 'string', 'max:50'],
            'id_kategori' => ['required', 'integer', 'exists:kategori_menu,id_kategori'],
            'harga' => ['required', 'numeric', 'min:0'],
            'harga_modal' => ['required', 'numeric', 'min:0'],
            'status' => ['required', Rule::in(['Aktif', 'Nonaktif'])],
        ];
    }

    public function messages(): array
    {
        return [
            'nama_menu.required' => 'Nama menu wajib diisi.',
            'id_kategori.required' => 'Kategori wajib dipilih.',
            'harga.required' => 'Harga jual wajib diisi.',
            'harga_modal.required' => 'Harga modal wajib diisi.',
        ];
    }
}
