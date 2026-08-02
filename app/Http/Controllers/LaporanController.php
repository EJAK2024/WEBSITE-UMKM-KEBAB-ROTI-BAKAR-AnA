<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $dari = $request->query('dari', now()->startOfMonth()->toDateString());
        $sampai = $request->query('sampai', now()->toDateString());

        $ringkasan = Pesanan::query()
            ->join('pembayaran', 'pembayaran.id_pesanan', '=', 'pesanan.id_pesanan')
            ->where('pesanan.status_pesanan', '!=', 'Dibatalkan')
            ->whereBetween(DB::raw('DATE(pesanan.tanggal_pesanan)'), [$dari, $sampai])
            ->selectRaw(
                'COUNT(*) AS jumlah_pesanan,
                 COALESCE(SUM(pembayaran.total_bayar), 0) AS total_penjualan,
                 COALESCE(SUM(pembayaran.biaya_ongkir), 0) AS total_ongkir,
                 SUM(CASE WHEN pesanan.jenis_pesanan = "Dine-in" THEN 1 ELSE 0 END) AS dine_in,
                 SUM(CASE WHEN pesanan.jenis_pesanan = "Take Away" THEN 1 ELSE 0 END) AS take_away,
                 SUM(CASE WHEN pesanan.jenis_pesanan = "Delivery" THEN 1 ELSE 0 END) AS delivery'
            )
            ->first();

        $totalHpp = DB::table('detail_pesanan as d')
            ->join('pesanan as p', 'p.id_pesanan', '=', 'd.id_pesanan')
            ->join('menu as m', 'm.id_menu', '=', 'd.id_menu')
            ->where('p.status_pesanan', '!=', 'Dibatalkan')
            ->whereBetween(DB::raw('DATE(p.tanggal_pesanan)'), [$dari, $sampai])
            ->selectRaw('COALESCE(SUM(m.harga_modal * d.jumlah), 0) AS total_hpp')
            ->value('total_hpp');

        $laba = (float) ($ringkasan->total_penjualan ?? 0) - (float) $totalHpp;

        $menuTerlaris = DB::table('detail_pesanan as d')
            ->join('pesanan as p', 'p.id_pesanan', '=', 'd.id_pesanan')
            ->join('menu as m', 'm.id_menu', '=', 'd.id_menu')
            ->join('kategori_menu as k', 'k.id_kategori', '=', 'm.id_kategori')
            ->whereBetween(DB::raw('DATE(p.tanggal_pesanan)'), [$dari, $sampai])
            ->where('p.status_pesanan', '!=', 'Dibatalkan')
            ->select('m.id_menu', 'm.nama_menu', 'k.nama_kategori', DB::raw('SUM(d.jumlah) AS jumlah_terjual'), DB::raw('SUM(d.subtotal) AS total_penjualan'))
            ->groupBy('m.id_menu', 'm.nama_menu', 'k.nama_kategori')
            ->orderByDesc('jumlah_terjual')
            ->get();

        $perHari = Pesanan::query()
            ->join('pembayaran', 'pembayaran.id_pesanan', '=', 'pesanan.id_pesanan')
            ->where('pesanan.status_pesanan', '!=', 'Dibatalkan')
            ->whereBetween(DB::raw('DATE(pesanan.tanggal_pesanan)'), [$dari, $sampai])
            ->selectRaw('DATE(pesanan.tanggal_pesanan) AS tanggal, COUNT(*) AS jumlah_pesanan, COALESCE(SUM(pembayaran.total_bayar), 0) AS total_penjualan')
            ->groupBy(DB::raw('DATE(pesanan.tanggal_pesanan)'))
            ->orderBy('tanggal')
            ->get();

        $metodeBayar = Pembayaran::query()
            ->join('pesanan', 'pesanan.id_pesanan', '=', 'pembayaran.id_pesanan')
            ->where('pesanan.status_pesanan', '!=', 'Dibatalkan')
            ->whereBetween(DB::raw('DATE(pesanan.tanggal_pesanan)'), [$dari, $sampai])
            ->select('pembayaran.metode_pembayaran', DB::raw('COUNT(*) AS jumlah'), DB::raw('COALESCE(SUM(pembayaran.total_bayar), 0) AS total'))
            ->groupBy('pembayaran.metode_pembayaran')
            ->get();

        return view('laporan.index', [
            'dari' => $dari,
            'sampai' => $sampai,
            'ringkasan' => $ringkasan,
            'totalHpp' => $totalHpp,
            'laba' => $laba,
            'menuTerlaris' => $menuTerlaris,
            'perHari' => $perHari,
            'metodeBayar' => $metodeBayar,
        ]);
    }
}
