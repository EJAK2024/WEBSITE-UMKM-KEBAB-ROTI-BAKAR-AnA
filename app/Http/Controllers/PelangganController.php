<?php

namespace App\Http\Controllers;

use App\Http\Requests\PelangganRequest;
use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function index(Request $request)
    {
        $pelanggan = Pelanggan::withCount('pesanan')
            ->when($request->query('cari'), fn ($q, $cari) => $q->where('nama_pelanggan', 'like', "%{$cari}%"))
            ->orderBy('id_pelanggan')
            ->paginate(10)
            ->withQueryString();

        return view('pelanggan.index', ['pelanggan' => $pelanggan, 'cari' => $request->query('cari')]);
    }

    public function create()
    {
        return view('pelanggan.form');
    }

    public function store(PelangganRequest $request)
    {
        Pelanggan::create($request->validated());

        return redirect()->route('pelanggan.index')->with('success', 'Pelanggan berhasil ditambahkan.');
    }

    public function edit(Pelanggan $pelanggan)
    {
        return view('pelanggan.form', ['pelanggan' => $pelanggan]);
    }

    public function update(PelangganRequest $request, Pelanggan $pelanggan)
    {
        $pelanggan->update($request->validated());

        return redirect()->route('pelanggan.index')->with('success', 'Pelanggan berhasil diperbarui.');
    }

    public function destroy(Pelanggan $pelanggan)
    {
        if ($pelanggan->pesanan()->exists()) {
            return back()->withErrors(['hapus' => 'Pelanggan tidak bisa dihapus karena punya riwayat pesanan.']);
        }
        $pelanggan->delete();

        return redirect()->route('pelanggan.index')->with('success', 'Pelanggan berhasil dihapus.');
    }
}
