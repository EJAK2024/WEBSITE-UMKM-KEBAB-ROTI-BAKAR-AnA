<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PesananController extends Controller
{
    public function index(Request $request)
    {
        $query = Pesanan::with(['pelanggan', 'karyawan', 'pembayaran'])
            ->withSum('detail as total_item', 'jumlah')
            ->latest('id_pesanan');

        if ($status = $request->query('status')) {
            $query->where('status_pesanan', $status);
        }
        if ($jenis = $request->query('jenis')) {
            $query->where('jenis_pesanan', $jenis);
        }
        if ($tanggal = $request->query('tanggal')) {
            $query->whereDate('tanggal_pesanan', $tanggal);
        }
        if ($cari = $request->query('cari')) {
            $query->where(function ($q) use ($cari) {
                $q->where('pesanan.id_pesanan', 'like', "%{$cari}%")
                    ->orWhereHas('pelanggan', fn ($p) => $p->where('nama_pelanggan', 'like', "%{$cari}%"));
            });
        }

        $pesanan = $query->paginate(15)->withQueryString();

        return view('pesanan.index', [
            'pesanan' => $pesanan,
            'statusPilihan' => $request->query('status'),
            'jenisPilihan' => $request->query('jenis'),
            'tanggal' => $request->query('tanggal'),
            'cari' => $request->query('cari'),
        ]);
    }

    public function show(Pesanan $pesanan)
    {
        $pesanan->load(['pelanggan', 'karyawan', 'detail.menu', 'pembayaran']);

        $kembalian = null;
        if ($pesanan->pembayaran?->metode_pembayaran === 'Tunai') {
            $kembalian = session('uang_dibayar') !== null ? (float) session('uang_dibayar') - (float) $pesanan->pembayaran->total_bayar : null;
        }

        return view('pesanan.show', compact('pesanan', 'kembalian'));
    }

    public function updateStatus(Request $request, Pesanan $pesanan)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(Pesanan::STATUS_PESANAN)],
        ]);

        $pesanan->update(['status_pesanan' => $data['status']]);

        return back()->with('success', "Status pesanan #{$pesanan->id_pesanan} diubah menjadi {$data['status']}.");
    }

    public function struk(Pesanan $pesanan)
    {
        $pesanan->load(['pelanggan', 'karyawan', 'detail.menu', 'pembayaran']);

        $kembalian = null;
        $uangDibayar = null;
        if ($pesanan->pembayaran?->metode_pembayaran === 'Tunai') {
            $uangDibayar = session('uang_dibayar');
            $kembalian = $uangDibayar !== null ? (float) $uangDibayar - (float) $pesanan->pembayaran->total_bayar : null;
        }

        return view('pesanan.struk', compact('pesanan', 'kembalian', 'uangDibayar'));
    }
}
