<?php

namespace App\Services;

use App\Models\Menu;
use App\Models\Pelanggan;
use App\Models\Pesanan;
use Illuminate\Support\Facades\DB;

class PesananService
{
    public function hitungOngkir(string $jenisPesanan, int $jumlahTotal): float
    {
        if ($jenisPesanan !== 'Delivery') {
            return 0;
        }

        if ($jumlahTotal >= (int) config('ongkir.gratis_min_item')) {
            return 0;
        }

        return (float) config('ongkir.tarif');
    }

    public function hitungSubtotal(array $items): array
    {
        $subtotalTotal = 0;
        $jumlahTotal = 0;
        $detailFinal = [];

        foreach ($items as $item) {
            $menu = Menu::find($item['id_menu']);

            if (!$menu || $menu->status !== 'Aktif') {
                throw new \RuntimeException("Menu id {$item['id_menu']} tidak ditemukan atau nonaktif.");
            }

            $subtotal = (float) $menu->harga * $item['jumlah'];
            $subtotalTotal += $subtotal;
            $jumlahTotal += $item['jumlah'];

            $detailFinal[] = [
                'menu' => $menu,
                'jumlah' => $item['jumlah'],
                'subtotal' => $subtotal,
            ];
        }

        return [
            'subtotal_total' => $subtotalTotal,
            'jumlah_total' => $jumlahTotal,
            'detail' => $detailFinal,
        ];
    }

    public function buatPesanan(array $data): int
    {
        $hitungan = $this->hitungSubtotal($data['items']);
        $biayaOngkir = $this->hitungOngkir($data['jenis_pesanan'], $hitungan['jumlah_total']);
        $totalBayar = $hitungan['subtotal_total'] + $biayaOngkir;

        return DB::transaction(function () use ($data, $hitungan, $biayaOngkir, $totalBayar) {
            $idPelanggan = $this->tentukanPelanggan($data);

            $pesanan = Pesanan::create([
                'id_pelanggan' => $idPelanggan,
                'id_karyawan' => auth()->id(),
                'jenis_pesanan' => $data['jenis_pesanan'],
                'jarak_km' => $data['jenis_pesanan'] === 'Delivery' ? $data['jarak_km'] : null,
                'status_pesanan' => 'Diproses',
            ]);

            foreach ($hitungan['detail'] as $d) {
                $pesanan->detail()->create([
                    'id_menu' => $d['menu']->id_menu,
                    'jumlah' => $d['jumlah'],
                    'subtotal' => $d['subtotal'],
                ]);
            }

            $pesanan->pembayaran()->create([
                'metode_pembayaran' => $data['metode_pembayaran'],
                'biaya_ongkir' => $biayaOngkir,
                'total_bayar' => $totalBayar,
            ]);

            return $pesanan->id_pesanan;
        });
    }

    private function tentukanPelanggan(array $data): int
    {
        $idPelanggan = $data['id_pelanggan'] ?? null;

        if ($idPelanggan) {
            return (int) $idPelanggan;
        }

        $pelangganBaru = $data['pelanggan_baru'];

        $pelanggan = Pelanggan::create([
            'nama_pelanggan' => trim($pelangganBaru['nama_pelanggan']),
            'no_telepon' => $pelangganBaru['no_telepon'] ?? null,
            'alamat' => $pelangganBaru['alamat'] ?? null,
        ]);

        return $pelanggan->id_pelanggan;
    }
}
