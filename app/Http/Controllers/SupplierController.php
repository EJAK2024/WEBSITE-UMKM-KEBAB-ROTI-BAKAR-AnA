<?php

namespace App\Http\Controllers;

use App\Http\Requests\SupplierRequest;
use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $supplier = Supplier::withCount('bahanUtama')
            ->when($request->query('cari'), fn ($q, $cari) => $q->where('nama_supplier', 'like', "%{$cari}%"))
            ->orderBy('id_supplier')
            ->paginate(10)
            ->withQueryString();

        return view('supplier.index', ['supplier' => $supplier, 'cari' => $request->query('cari')]);
    }

    public function create()
    {
        return view('supplier.form');
    }

    public function store(SupplierRequest $request)
    {
        Supplier::create($request->validated());

        return redirect()->route('supplier.index')->with('success', 'Supplier berhasil ditambahkan.');
    }

    public function edit(Supplier $supplier)
    {
        return view('supplier.form', ['supplier' => $supplier]);
    }

    public function update(SupplierRequest $request, Supplier $supplier)
    {
        $supplier->update($request->validated());

        return redirect()->route('supplier.index')->with('success', 'Supplier berhasil diperbarui.');
    }

    public function destroy(Supplier $supplier)
    {
        if ($supplier->bahanUtama()->exists() || $supplier->bahanCadangan()->exists()) {
            return back()->withErrors(['hapus' => 'Supplier tidak bisa dihapus karena masih dipakai bahan baku.']);
        }
        $supplier->delete();

        return redirect()->route('supplier.index')->with('success', 'Supplier berhasil dihapus.');
    }
}
