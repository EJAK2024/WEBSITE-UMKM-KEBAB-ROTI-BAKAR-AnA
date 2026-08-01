<?php

namespace App\Http\Controllers;

use App\Http\Requests\JabatanRequest;
use App\Models\Jabatan;
use Illuminate\Http\Request;

class JabatanController extends Controller
{
    public function index(Request $request)
    {
        $jabatan = Jabatan::withCount('karyawan')
            ->when($request->query('cari'), fn ($q, $cari) => $q->where('nama_jabatan', 'like', "%{$cari}%"))
            ->orderBy('id_jabatan')
            ->paginate(10)
            ->withQueryString();

        return view('jabatan.index', ['jabatan' => $jabatan, 'cari' => $request->query('cari')]);
    }

    public function create()
    {
        return view('jabatan.form');
    }

    public function store(JabatanRequest $request)
    {
        Jabatan::create($request->validated());

        return redirect()->route('jabatan.index')->with('success', 'Jabatan berhasil ditambahkan.');
    }

    public function edit(Jabatan $jabatan)
    {
        return view('jabatan.form', ['jabatan' => $jabatan]);
    }

    public function update(JabatanRequest $request, Jabatan $jabatan)
    {
        $jabatan->update($request->validated());

        return redirect()->route('jabatan.index')->with('success', 'Jabatan berhasil diperbarui.');
    }

    public function destroy(Jabatan $jabatan)
    {
        if ($jabatan->karyawan()->exists()) {
            return back()->withErrors(['hapus' => 'Jabatan tidak bisa dihapus karena masih dipakai karyawan.']);
        }
        $jabatan->delete();

        return redirect()->route('jabatan.index')->with('success', 'Jabatan berhasil dihapus.');
    }
}
