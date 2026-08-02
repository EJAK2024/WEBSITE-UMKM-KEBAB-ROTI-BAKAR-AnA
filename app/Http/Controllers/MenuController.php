<?php

namespace App\Http\Controllers;

use App\Http\Requests\MenuRequest;
use App\Models\KategoriMenu;
use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $menu = Menu::with('kategori')
            ->when($request->query('cari'), fn ($q, $cari) => $q->where('nama_menu', 'like', "%{$cari}%"))
            ->when($request->query('kategori'), fn ($q, $kategori) => $q->where('menu.id_kategori', $kategori))
            ->when($request->query('status'), fn ($q, $status) => $q->where('status', $status))
            ->orderBy('id_menu')
            ->paginate(10)
            ->withQueryString();

        return view('menu.index', [
            'menu' => $menu,
            'kategoriList' => KategoriMenu::orderBy('nama_kategori')->get(),
            'cari' => $request->query('cari'),
            'kategoriPilihan' => $request->query('kategori'),
            'statusPilihan' => $request->query('status'),
        ]);
    }

    public function create()
    {
        return view('menu.form', [
            'kategoriList' => KategoriMenu::orderBy('nama_kategori')->get(),
        ]);
    }

    public function store(MenuRequest $request)
    {
        Menu::create($request->validated());

        return redirect()->route('menu.index')->with('success', 'Menu berhasil ditambahkan.');
    }

    public function edit(Menu $menu)
    {
        return view('menu.form', [
            'menu' => $menu,
            'kategoriList' => KategoriMenu::orderBy('nama_kategori')->get(),
        ]);
    }

    public function update(MenuRequest $request, Menu $menu)
    {
        $menu->update($request->validated());

        return redirect()->route('menu.index')->with('success', 'Menu berhasil diperbarui.');
    }

    public function destroy(Menu $menu)
    {
        if ($menu->detail()->exists()) {
            $menu->update(['status' => 'Nonaktif']);
            return redirect()->route('menu.index')->with('success', 'Menu berhasil dinonaktifkan karena sudah dipakai di transaksi.');
        }
        $menu->bahanBaku()->detach();
        $menu->delete();

        return redirect()->route('menu.index')->with('success', 'Menu berhasil dihapus.');
    }
}
