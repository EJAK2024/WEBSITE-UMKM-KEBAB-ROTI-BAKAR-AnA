<?php

namespace App\Services;

use App\Models\BahanBaku;
use App\Models\Menu;
use App\Models\Pelanggan;
use App\Models\Pesanan;
use Illuminate\Support\Facades\DB;

class PesananService
{
    public function hitungOngkir(string $jenisPesanan, int $jumlahTotal, ?float $jarakMeter = null): float
    {
        if ($jenisPesanan !== 'Delivery') {
            return 0;
        }

        $jarak = (float) ($jarakMeter ?? 0);

        // Gratis ongkir jika qty > 4 DAN jarak <= 800m
        if ($jumlahTotal >= (int) config('ongkir.gratis_min_item')
            && $jarak <= (int) config('ongkir.gratis_max_jarak_m')) {
            return 0;
        }

        // Jarak > 800m: Rp3000 per 500m
        if ($jarak > (int) config('ongkir.gratis_max_jarak_m')) {
            $lebihDari = $jarak - (int) config('ongkir.gratis_max_jarak_m');
            $blok500m = ceil($lebihDari / 500);
            return $blok500m * (float) config('ongkir.jarak_biaya_per_500m');
        }

        // Jarak <= 800m tapi qty < 4: tetap bayar ongkir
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
        $jarakMeter = null;
        if ($data['jenis_pesanan'] === 'Delivery') {
            $jarakMeter = (float) ($data['jarak_km'] ?? 0);
            if ($jarakMeter <= 0 && !empty($data['id_pelanggan'])) {
                $pelanggan = Pelanggan::find($data['id_pelanggan']);
                $jarakMeter = (float) ($pelanggan?->jarak_meter ?? 0);
            }
        }
        $biayaOngkir = $this->hitungOngkir($data['jenis_pesanan'], $hitungan['jumlah_total'], $jarakMeter);
        $totalBayar = $hitungan['subtotal_total'] + $biayaOngkir;

        return DB::transaction(function () use ($data, $hitungan, $biayaOngkir, $totalBayar) {
            $idPelanggan = $this->tentukanPelanggan($data);

            $pesanan = Pesanan::create([
                'id_pelanggan' => $idPelanggan,
                'id_karyawan' => auth()->id(),
                'jenis_pesanan' => $data['jenis_pesanan'],
                'jarak_meter' => $data['jenis_pesanan'] === 'Delivery' ? (int) ($data['jarak_km'] ?? 0) : null,
                'status_pesanan' => 'Diproses',
            ]);

            foreach ($hitungan['detail'] as $d) {
                $pesanan->detail()->create([
                    'id_menu' => $d['menu']->id_menu,
                    'jumlah' => $d['jumlah'],
                    'subtotal' => $d['subtotal'],
                ]);

                $this->kurangiStok($d['menu']->id_menu, $d['jumlah']);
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

    private function kurangiStok(int $idMenu, int $jumlahMenu): void
    {
        $bahanList = DB::table('menu_bahan_baku')
            ->where('id_menu', $idMenu)
            ->get();

        foreach ($bahanList as $bahan) {
            $qtyDipakai = (float) $bahan->qty_per_menu * $jumlahMenu;

            $stokSekarang = DB::table('bahan_baku')
                ->where('id_bahan', $bahan->id_bahan)
                ->lockForUpdate()
                ->value('stok');

            if ((float) $stokSekarang < $qtyDipakai) {
                $namaBahan = DB::table('bahan_baku')
                    ->where('id_bahan', $bahan->id_bahan)
                    ->value('nama_bahan');

                throw new \RuntimeException("Stok bahan \"{$namaBahan}\" tidak mencukupi. Sisa: {$stokSekarang}, dibutuhkan: {$qtyDipakai}");
            }

            DB::table('bahan_baku')
                ->where('id_bahan', $bahan->id_bahan)
                ->decrement('stok', $qtyDipakai);
        }
    }
}
