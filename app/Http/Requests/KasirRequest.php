<?php

namespace App\Http\Requests;

use App\Models\Pembayaran;
use App\Models\Pesanan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class KasirRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'jenis_pesanan' => ['required', Rule::in(Pesanan::JENIS_PESANAN)],
            'jarak_km' => ['nullable', 'integer', 'min:0', 'max:99999'],
            'id_pelanggan' => ['nullable', 'integer', 'exists:pelanggan,id_pelanggan'],
            'pelanggan_baru.nama_pelanggan' => ['nullable', 'string', 'max:50'],
            'pelanggan_baru.no_telepon' => ['nullable', 'string', 'max:20'],
            'pelanggan_baru.alamat' => ['nullable', 'string', 'max:150'],
            'metode_pembayaran' => ['required', Rule::in(Pembayaran::METODE_PEMBAYARAN)],
            'uang_dibayar' => ['nullable', 'numeric', 'min:0'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.id_menu' => ['required', 'integer', 'exists:menu,id_menu'],
            'items.*.jumlah' => ['required', 'integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'jenis_pesanan.required' => 'Jenis pesanan wajib dipilih.',
            'metode_pembayaran.required' => 'Metode pembayaran wajib dipilih.',
            'items.required' => 'Keranjang masih kosong.',
            'items.min' => 'Keranjang masih kosong.',
            'items.*.id_menu.exists' => 'Menu tidak ditemukan.',
            'items.*.jumlah.min' => 'Jumlah minimal 1.',
        ];
    }

    public function prepareForValidation(): void
    {
        if ($this->id_pelanggan === '') {
            $this->merge(['id_pelanggan' => null]);
        }
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $data = $this->input();

            if ($data['jenis_pesanan'] === 'Delivery' && empty($data['jarak_km'])) {
                $validator->errors()->add('jarak_km', 'Jarak (meter) wajib diisi untuk pesanan Delivery.');
            }

            if (empty($data['id_pelanggan'])) {
                if (empty($data['pelanggan_baru']['nama_pelanggan'])) {
                    $validator->errors()->add('pelanggan_baru.nama_pelanggan', 'Nama pelanggan wajib diisi untuk pelanggan baru.');
                }

                if ($data['jenis_pesanan'] === 'Delivery' && empty($data['pelanggan_baru']['alamat'])) {
                    $validator->errors()->add('pelanggan_baru.alamat', 'Alamat wajib diisi untuk pesanan Delivery.');
                }
            }
        });
    }
}
