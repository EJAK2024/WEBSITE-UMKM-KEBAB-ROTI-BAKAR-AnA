<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Struk Pesanan #{{ $pesanan->id_pesanan }}</title>
    <style>
        body { font-family: 'Courier New', monospace; font-size: 13px; color: #000; max-width: 320px; margin: 0 auto; }
        .center { text-align: center; }
        .bold { font-weight: bold; }
        hr { border: none; border-top: 1px dashed #000; margin: 6px 0; }
        table { width: 100%; }
        td { vertical-align: top; }
        .right { text-align: right; }
        .no-print { margin: 16px 0; text-align: center; }
        @media print {
            .no-print { display: none; }
            @page { margin: 0.5cm; }
        }
    </style>
</head>
<body>
    <div class="no-print">
        <button onclick="window.print()" class="btn-print" style="padding:8px 24px;font-size:14px;cursor:pointer;">🖨️ Cetak Struk</button>
        <button onclick="window.close()" style="padding:8px 24px;font-size:14px;cursor:pointer;">Tutup</button>
    </div>

    <div class="center">
        <div class="bold" style="font-size:16px;">KEBAB &amp; ROTI BAKAR AnA</div>
        <div>Jl. Simpang Len</div>
        <div>SISTEM POS KEBAB&ROTI BAKAR AnA</div>
    </div>

    <hr>
    <table>
        <tr><td>No.</td><td class="right">#{{ $pesanan->id_pesanan }}</td></tr>
        <tr><td>Tanggal</td><td class="right">{{ $pesanan->tanggal_pesanan->format('d/m/Y H:i') }}</td></tr>
        <tr><td>Kasir</td><td class="right">{{ $pesanan->karyawan?->nama_karyawan }}</td></tr>
        <tr><td>Jenis</td><td class="right">{{ $pesanan->jenis_pesanan }}@if ($pesanan->jarak_meter !== null) ({{ $pesanan->jarak_meter }}m)@endif</td></tr>
        <tr><td>Pelanggan</td><td class="right">{{ $pesanan->pelanggan?->nama_pelanggan }}</td></tr>
    </table>

    <hr>

    @foreach ($pesanan->detail as $d)
        <table>
            <tr>
                <td>{{ $d->menu?->nama_menu }}</td>
                <td class="right">{{ number_format($d->jumlah) }} x {{ number_format($d->menu?->harga, 0, ',', '.') }}</td>
            </tr>
            <tr><td colspan="2" class="right">{{ number_format($d->subtotal, 0, ',', '.') }}</td></tr>
        </table>
    @endforeach

    <hr>
    <table>
        <tr>
            <td class="bold">Subtotal</td>
            <td class="right">{{ number_format($pesanan->detail->sum('subtotal'), 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Ongkir</td>
            <td class="right">{{ number_format($pesanan->pembayaran?->biaya_ongkir, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td class="bold" style="font-size:15px;">TOTAL</td>
            <td class="right bold" style="font-size:15px;">{{ number_format($pesanan->pembayaran?->total_bayar, 0, ',', '.') }}</td>
        </tr>
        <tr><td>Metode</td><td class="right">{{ $pesanan->pembayaran?->metode_pembayaran }}</td></tr>
        @if ($pesanan->pembayaran?->metode_pembayaran === 'Tunai' && $uangDibayar !== null)
            <tr><td>Dibayar</td><td class="right">{{ number_format($uangDibayar, 0, ',', '.') }}</td></tr>
            <tr><td class="bold">Kembalian</td><td class="right bold">{{ number_format($kembalian, 0, ',', '.') }}</td></tr>
        @endif
    </table>

    <hr>
    <div class="center">
        <div>Terima kasih telah berbelanja di</div>
        <div class="bold">Kebab &amp; Roti Bakar AnA</div>
        <div style="margin-top:4px;">~ Sampai jumpa lagi ~</div>
    </div>
</body>
</html>
