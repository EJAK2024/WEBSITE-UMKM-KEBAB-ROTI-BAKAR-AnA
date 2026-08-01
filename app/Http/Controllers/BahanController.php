<?php

namespace App\Http\Controllers;

use App\Http\Requests\BahanRequest;
use App\Models\BahanBaku;
use App\Models\Supplier;
use Illuminate\Http\Request;

class BahanController extends Controller
{
    public function index(Request $request)
    {
        $bahan = BahanBaku::with(['supplierUtama', 'supplierCadangan'])
            ->when($request->query('cari'), fn ($q, $cari) => $q->where('nama_bahan', 'like', "%{$cari}%"))
            ->orderBy('id_bahan')
            ->paginate(10)
            ->withQueryString();

        return view('bahan.index', ['bahan' => $bahan, 'cari' => $request->query('cari')]);
    }

    public function create()
    {
        return view('bahan.form', ['supplierList' => Supplier::orderBy('nama_supplier')->get()]);
    }

    public function store(BahanRequest $request)
    {
        BahanBaku::create($request->validated());

        return redirect()->route('bahan.index')->with('success', 'Bahan baku berhasil ditambahkan.');
    }

    public function edit(BahanBaku $bahan)
    {
        return view('bahan.form', [
            'bahan' => $bahan,
            'supplierList' => Supplier::orderBy('nama_supplier')->get(),
        ]);
    }

    public function update(BahanRequest $request, BahanBaku $bahan)
    {
        $bahan->update($request->validated());

        return redirect()->route('bahan.index')->with('success', 'Bahan baku berhasil diperbarui.');
    }

    public function destroy(BahanBaku $bahan)
    {
        if ($bahan->menus()->exists()) {
            return back()->withErrors(['hapus' => 'Bahan baku tidak bisa dihapus karena masih dipakai menu.']);
        }
        $bahan->delete();

        return redirect()->route('bahan.index')->with('success', 'Bahan baku berhasil dihapus.');
    }
}
