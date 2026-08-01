<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Pelanggan;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $tanggal = now()->toDateString();

        $hariIni = Pesanan::query()
            ->join('pembayaran', 'pembayaran.id_pesanan', '=', 'pesanan.id_pesanan')
            ->whereDate('pesanan.tanggal_pesanan', $tanggal)
            ->selectRaw(
                'COUNT(*) AS jumlah_pesanan,
                 COALESCE(SUM(pembayaran.total_bayar), 0) AS total_penjualan,
                 COALESCE(SUM(CASE WHEN pesanan.jenis_pesanan = "Delivery" THEN pembayaran.biaya_ongkir ELSE 0 END), 0) AS total_ongkir,
                 SUM(CASE WHEN pesanan.status_pesanan = "Diproses" THEN 1 ELSE 0 END) AS pesanan_proses,
                 SUM(CASE WHEN pesanan.status_pesanan = "Dibatalkan" THEN 1 ELSE 0 END) AS pesanan_batal'
            )
            ->first();

        $keseluruhan = (object) [
            'total_pesanan' => Pesanan::count(),
            'total_penjualan' => (float) Pembayaran::sum('total_bayar'),
            'total_menu' => Menu::where('status', 'Aktif')->count(),
            'total_pelanggan' => Pelanggan::count(),
        ];

        $penjualan7Hari = Pesanan::query()
            ->join('pembayaran', 'pembayaran.id_pesanan', '=', 'pesanan.id_pesanan')
            ->where('pesanan.status_pesanan', '!=', 'Dibatalkan')
            ->whereBetween('pesanan.tanggal_pesanan', [now()->subDays(6)->startOfDay(), now()->endOfDay()])
            ->selectRaw('DATE(pesanan.tanggal_pesanan) AS tanggal, SUM(pembayaran.total_bayar) AS total')
            ->groupBy(DB::raw('DATE(pesanan.tanggal_pesanan)'))
            ->orderBy('tanggal')
            ->get()
            ->keyBy('tanggal');

        $grafikTanggal = [];
        $grafikNilai = [];
        for ($i = 6; $i >= 0; $i--) {
            $t = now()->subDays($i)->toDateString();
            $grafikTanggal[] = now()->subDays($i)->format('d/m');
            $grafikNilai[] = (float) ($penjualan7Hari[$t]->total ?? 0);
        }

        $menuTerlaris = DB::table('detail_pesanan as d')
            ->join('pesanan as p', 'p.id_pesanan', '=', 'd.id_pesanan')
            ->join('menu as m', 'm.id_menu', '=', 'd.id_menu')
            ->where('p.status_pesanan', '!=', 'Dibatalkan')
            ->select('m.nama_menu', DB::raw('SUM(d.jumlah) AS terjual'))
            ->groupBy('m.nama_menu')
            ->orderByDesc('terjual')
            ->limit(5)
            ->get();

        $pesananTerbaru = Pesanan::with(['pelanggan', 'pembayaran'])
            ->latest('id_pesanan')
            ->limit(5)
            ->get();

        return view('dashboard.index', compact(
            'tanggal',
            'hariIni',
            'keseluruhan',
            'grafikTanggal',
            'grafikNilai',
            'menuTerlaris',
            'pesananTerbaru',
        ));
    }
}
