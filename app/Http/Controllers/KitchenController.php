<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Http\Request;

class KitchenController extends Controller
{
    public function index()
    {
        $pesanan = Pesanan::with(['pelanggan', 'detail.menu', 'pembayaran'])
            ->whereIn('status_pesanan', ['Diproses'])
            ->orderBy('tanggal_pesanan')
            ->get();

        $selesaiHariIni = Pesanan::with(['pelanggan', 'detail.menu'])
            ->where('status_pesanan', 'Selesai')
            ->whereDate('tanggal_pesanan', today())
            ->latest('tanggal_pesanan')
            ->limit(20)
            ->get();

        return view('kitchen.index', compact('pesanan', 'selesaiHariIni'));
    }
}
