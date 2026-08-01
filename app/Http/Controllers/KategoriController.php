<?php

namespace App\Http\Controllers;

use App\Http\Requests\KategoriRequest;
use App\Models\KategoriMenu;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index(Request $request)
    {
        $kategori = KategoriMenu::withCount('menus')
            ->when($request->query('cari'), fn ($q, $cari) => $q->where('nama_kategori', 'like', "%{$cari}%"))
            ->orderBy('id_kategori')
            ->paginate(10)
            ->withQueryString();

        return view('kategori.index', ['kategori' => $kategori, 'cari' => $request->query('cari')]);
    }

    public function create()
    {
        return view('kategori.form');
    }

    public function store(KategoriRequest $request)
    {
        KategoriMenu::create($request->validated());

        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(KategoriMenu $kategori)
    {
        return view('kategori.form', ['kategori' => $kategori]);
    }

    public function update(KategoriRequest $request, KategoriMenu $kategori)
    {
        $kategori->update($request->validated());

        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(KategoriMenu $kategori)
    {
        if ($kategori->menus()->exists()) {
            return back()->withErrors(['hapus' => 'Kategori tidak bisa dihapus karena masih dipakai oleh menu.']);
        }
        $kategori->delete();

        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil dihapus.');
    }
}
