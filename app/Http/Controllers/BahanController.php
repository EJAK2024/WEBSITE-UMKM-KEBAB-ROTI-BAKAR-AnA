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

        return response()->view('bahan.index', ['bahan' => $bahan, 'cari' => $request->query('cari')])
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    public function create()
    {
        return view('bahan.form', [
            'bahan' => null,
            'supplierList' => Supplier::orderBy('nama_supplier')->get(),
        ]);
    }

    public function store(BahanRequest $request)
    {
        BahanBaku::create($request->validated());

        $lastPage = BahanBaku::count() > 0 ? (int) ceil(BahanBaku::count() / 10) : 1;

        return redirect()->route('bahan.index', ['page' => $lastPage])->with('success', 'Bahan baku berhasil ditambahkan.');
    }

    public function edit(BahanBaku $bahan)
    {
        return response()->view('bahan.form', [
            'bahan' => $bahan,
            'supplierList' => Supplier::orderBy('nama_supplier')->get(),
            'currentPage' => request()->query('page', 1),
        ])
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    public function update(BahanRequest $request, BahanBaku $bahan)
    {
        $bahan->update($request->validated());

        $page = $request->query('page', 1);

        return redirect()->route('bahan.index', ['page' => $page])->with('success', 'Bahan baku berhasil diperbarui.');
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
