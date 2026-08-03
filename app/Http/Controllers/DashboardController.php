<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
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

        $stokRendah = BahanBaku::where('stok', '<=', DB::raw('stok_minimum'))
            ->with('supplierUtama', 'supplierCadangan')
            ->orderBy('stok')
            ->get();

        $stokHabis = BahanBaku::where('stok', '<=', 0)
            ->count();

        $kedaluwarsa3Hari = BahanBaku::whereNotNull('tanggal_kedaluwarsa')
            ->where('tanggal_kedaluwarsa', '<=', now()->addDays(3))
            ->orderBy('tanggal_kedaluwarsa')
            ->get();

        $totalHppHariIni = DB::table('detail_pesanan as d')
            ->join('pesanan as p', 'p.id_pesanan', '=', 'd.id_pesanan')
            ->join('menu as m', 'm.id_menu', '=', 'd.id_menu')
            ->whereDate('p.tanggal_pesanan', $tanggal)
            ->where('p.status_pesanan', '!=', 'Dibatalkan')
            ->selectRaw('COALESCE(SUM(m.harga_modal * d.jumlah), 0) AS total_hpp')
            ->value('total_hpp');

        $labaHariIni = (float) ($hariIni->total_penjualan ?? 0) - (float) $totalHppHariIni;

        $totalHppKeseluruhan = DB::table('detail_pesanan as d')
            ->join('pesanan as p', 'p.id_pesanan', '=', 'd.id_pesanan')
            ->join('menu as m', 'm.id_menu', '=', 'd.id_menu')
            ->where('p.status_pesanan', '!=', 'Dibatalkan')
            ->selectRaw('COALESCE(SUM(m.harga_modal * d.jumlah), 0) AS total_hpp')
            ->value('total_hpp');

        $labaKeseluruhan = (float) $keseluruhan->total_penjualan - (float) $totalHppKeseluruhan;

        $jamRamai = Pesanan::whereDate('tanggal_pesanan', $tanggal)
            ->where('status_pesanan', '!=', 'Dibatalkan')
            ->selectRaw('HOUR(tanggal_pesanan) AS jam, COUNT(*) AS jumlah')
            ->groupBy('jam')
            ->orderBy('jam')
            ->get();

        $jamRamaiLabel = [];
        $jamRamaiData = [];
        for ($h = 8; $h <= 22; $h++) {
            $jamRamaiLabel[] = sprintf('%02d:00', $h);
            $found = $jamRamai->firstWhere('jam', $h);
            $jamRamaiData[] = $found ? $found->jumlah : 0;
        }

        $rekomendasiRestock = BahanBaku::where('stok', '<=', DB::raw('stok_minimum'))
            ->with('supplierUtama', 'supplierCadangan')
            ->orderBy('stok')
            ->get()
            ->map(function ($b) {
                $kebutuhan = (float) $b->stok_minimum * 2 - (float) $b->stok;
                $b->qty_rekomendasi = max(0, round($kebutuhan, 2));
                $b->supplier_prioritas = $b->supplierUtama ?? $b->supplierCadangan;
                return $b;
            });

        $jamPerHari = 10;
        $hariAnalisis = 30;
        $totalJamAnalisis = $jamPerHari * $hariAnalisis;

        $konsumsiPerBahan = DB::table('detail_pesanan as dp')
            ->join('pesanan as p', 'p.id_pesanan', '=', 'dp.id_pesanan')
            ->join('menu_bahan_baku as mbb', 'mbb.id_menu', '=', 'dp.id_menu')
            ->where('p.status_pesanan', '!=', 'Dibatalkan')
            ->where('p.tanggal_pesanan', '>=', now()->subDays($hariAnalisis))
            ->select('mbb.id_bahan', DB::raw('SUM(dp.jumlah * mbb.qty_per_menu) AS total_terpakai'))
            ->groupBy('mbb.id_bahan')
            ->pluck('total_terpakai', 'id_bahan');

        $rekomendasiRestock->each(function ($b) use ($konsumsiPerBahan, $totalJamAnalisis) {
            $totalTerpakai = (float) ($konsumsiPerBahan[$b->id_bahan] ?? 0);
            $stokSekarang = (float) $b->stok;

            if ($stokSekarang <= 0 || $totalTerpakai <= 0) {
                $b->sisa_jam = 0;
                $b->sisa_menit = 0;
                $b->sisa_detik = 0;
                $b->laju_konsumsi = 0;
                return;
            }

            $lajuPerJam = $totalTerpakai / $totalJamAnalisis;
            $b->laju_konsumsi = $lajuPerJam;
            $sisaJamTotal = $stokSekarang / $lajuPerJam;

            $b->sisa_jam = (int) floor($sisaJamTotal);
            $sisaSetelahJam = ($sisaJamTotal - $b->sisa_jam) * 60;
            $b->sisa_menit = (int) floor($sisaSetelahJam);
            $sisaSetelahMenit = ($sisaSetelahJam - $b->sisa_menit) * 60;
            $b->sisa_detik = (int) round($sisaSetelahMenit);
        });

        return view('dashboard.index', compact(
            'tanggal',
            'hariIni',
            'keseluruhan',
            'grafikTanggal',
            'grafikNilai',
            'menuTerlaris',
            'pesananTerbaru',
            'stokRendah',
            'stokHabis',
            'kedaluwarsa3Hari',
            'labaHariIni',
            'labaKeseluruhan',
            'jamRamai',
            'jamRamaiLabel',
            'jamRamaiData',
            'rekomendasiRestock',
        ));
    }
}
