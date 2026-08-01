<?php

namespace App\Http\Controllers;

use App\Http\Requests\KaryawanStoreRequest;
use App\Http\Requests\KaryawanUpdateRequest;
use App\Models\Jabatan;
use App\Models\Karyawan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class KaryawanController extends Controller
{
    public function index(Request $request)
    {
        $karyawan = Karyawan::with('jabatan')
            ->when($request->query('cari'), fn ($q, $cari) => $q->where('nama_karyawan', 'like', "%{$cari}%"))
            ->orderBy('id_karyawan')
            ->paginate(10)
            ->withQueryString();

        return view('karyawan.index', ['karyawan' => $karyawan, 'cari' => $request->query('cari')]);
    }

    public function create()
    {
        return view('karyawan.form', ['jabatanList' => Jabatan::orderBy('nama_jabatan')->get()]);
    }

    public function store(KaryawanStoreRequest $request)
    {
        $data = $request->validated();

        $karyawan = Karyawan::create([
            'nama_karyawan' => $data['nama_karyawan'],
            'no_telepon' => $data['no_telepon'] ?? null,
            'username' => $data['username'],
            'password' => Hash::make($data['password']),
        ]);
        $karyawan->jabatan()->sync($data['jabatan'] ?? []);

        return redirect()->route('karyawan.index')->with('success', 'Karyawan berhasil ditambahkan.');
    }

    public function edit(Karyawan $karyawan)
    {
        return view('karyawan.form', [
            'karyawan' => $karyawan,
            'jabatanList' => Jabatan::orderBy('nama_jabatan')->get(),
        ]);
    }

    public function update(KaryawanUpdateRequest $request, Karyawan $karyawan)
    {
        $data = $request->validated();

        $karyawan->update([
            'nama_karyawan' => $data['nama_karyawan'],
            'no_telepon' => $data['no_telepon'] ?? null,
            'username' => $data['username'],
            'password' => !empty($data['password']) ? Hash::make($data['password']) : $karyawan->password,
        ]);
        $karyawan->jabatan()->sync($data['jabatan'] ?? []);

        return redirect()->route('karyawan.index')->with('success', 'Karyawan berhasil diperbarui.');
    }

    public function destroy(Karyawan $karyawan)
    {
        if ($karyawan->pesanan()->exists()) {
            return back()->withErrors(['hapus' => 'Karyawan tidak bisa dihapus karena punya riwayat pesanan.']);
        }
        $karyawan->jabatan()->detach();
        $karyawan->delete();

        return redirect()->route('karyawan.index')->with('success', 'Karyawan berhasil dihapus.');
    }
}
