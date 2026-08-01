<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SupplierRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_supplier' => ['required', 'string', 'max:50'],
            'jenis_pasokan' => ['required', 'string', 'max:50'],
            'peran' => ['required', Rule::in(['Utama', 'Cadangan'])],
        ];
    }

    public function messages(): array
    {
        return [
            'nama_supplier.required' => 'Nama supplier wajib diisi.',
            'jenis_pasokan.required' => 'Jenis pasokan wajib diisi.',
        ];
    }
}
