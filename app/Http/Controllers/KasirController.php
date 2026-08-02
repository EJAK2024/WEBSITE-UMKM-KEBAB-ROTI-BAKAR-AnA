<?php

namespace App\Http\Controllers;

use App\Http\Requests\KasirRequest;
use App\Models\KategoriMenu;
use App\Models\Pelanggan;
use App\Services\PesananService;

class KasirController extends Controller
{
    public function __construct(
        private PesananService $pesananService,
    ) {}

    public function index()
    {
        $kategori = KategoriMenu::with(['menus' => fn ($q) => $q->where('status', 'Aktif')])->get();

        $pelanggan = Pelanggan::orderBy('nama_pelanggan')->get();

        return view('kasir.index', [
            'kategori' => $kategori,
            'pelanggan' => $pelanggan,
            'ongkirTarif' => config('ongkir.jarak_biaya_per_500m'),
            'ongkirGratisMinItem' => config('ongkir.gratis_min_item'),
            'ongkirGratisMaxJarak' => config('ongkir.gratis_max_jarak_m'),
        ]);
    }

    public function store(KasirRequest $request)
    {
        $data = $request->validated();

        $idPesanan = $this->pesananService->buatPesanan($data);

        return redirect()
            ->route('pesanan.show', $idPesanan)
            ->with('success', "Pesanan #{$idPesanan} berhasil dibuat.")
            ->with('uang_dibayar', $data['uang_dibayar'] ?? null);
    }
}
