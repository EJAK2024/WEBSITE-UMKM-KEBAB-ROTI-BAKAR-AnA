@extends('layouts.app')

@section('title', 'Pesanan #' . $pesanan->id_pesanan)

@section('page', 'Detail Pesanan #' . $pesanan->id_pesanan)

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('pesanan.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i></a>
            <h5 class="fw-bold mb-0">Pesanan #{{ $pesanan->id_pesanan }}</h5>
            @include('partials.badge-status', ['status' => $pesanan->status_pesanan])
        </div>
        <div class="d-flex gap-2 no-print">
            <a href="{{ route('pesanan.struk', $pesanan) }}" target="_blank" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-printer me-1"></i>Cetak Struk
            </a>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card mb-3">
                <div class="card-header bg-white fw-semibold">Item Pesanan</div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Menu</th>
                                <th class="text-center">Harga</th>
                                <th class="text-center">Jumlah</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pesanan->detail as $d)
                                <tr>
                                    <td>{{ $d->menu?->nama_menu }}</td>
                                    <td class="text-center">{{ \App\Support\Format::rupiah($d->menu?->harga) }}</td>
                                    <td class="text-center">{{ $d->jumlah }}</td>
                                    <td class="text-end">{{ \App\Support\Format::rupiah($d->subtotal) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <td colspan="3" class="text-end">Subtotal</td>
                                <td class="text-end">{{ \App\Support\Format::rupiah($pesanan->detail->sum('subtotal')) }}</td>
                            </tr>
                            <tr>
                                <td colspan="3" class="text-end">Biaya Ongkir</td>
                                <td class="text-end">{{ \App\Support\Format::rupiah($pesanan->pembayaran?->biaya_ongkir) }}</td>
                            </tr>
                            <tr>
                                <td colspan="3" class="text-end fw-bold">Total Bayar</td>
                                <td class="text-end fw-bold brand-text">{{ \App\Support\Format::rupiah($pesanan->pembayaran?->total_bayar) }}</td>
                            </tr>
                            @if ($pesanan->pembayaran?->metode_pembayaran === 'Tunai' && $kembalian !== null)
                                <tr>
                                    <td colspan="3" class="text-end">Uang Dibayar</td>
                                    <td class="text-end">{{ \App\Support\Format::rupiah(session('uang_dibayar')) }}</td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="text-end">Kembalian</td>
                                    <td class="text-end">{{ \App\Support\Format::rupiah($kembalian) }}</td>
                                </tr>
                            @endif
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card mb-3">
                <div class="card-header bg-white fw-semibold">Informasi Pesanan</div>
                <div class="card-body small">
                    <div class="row mb-2"><div class="col-5 text-secondary">Pelanggan</div><div class="col-7 fw-semibold">{{ $pesanan->pelanggan?->nama_pelanggan }}</div></div>
                    <div class="row mb-2"><div class="col-5 text-secondary">No. Telepon</div><div class="col-7">{{ $pesanan->pelanggan?->no_telepon ?: '-' }}</div></div>
                    <div class="row mb-2"><div class="col-5 text-secondary">Alamat</div><div class="col-7">{{ $pesanan->pelanggan?->alamat ?: '-' }}</div></div>
                    <hr class="my-2">
                    <div class="row mb-2"><div class="col-5 text-secondary">Kasir</div><div class="col-7">{{ $pesanan->karyawan?->nama_karyawan }}</div></div>
                    <div class="row mb-2"><div class="col-5 text-secondary">Tanggal</div><div class="col-7">{{ $pesanan->tanggal_pesanan->format('d/m/Y H:i') }}</div></div>
                    <div class="row mb-2"><div class="col-5 text-secondary">Jenis</div><div class="col-7">{{ $pesanan->jenis_pesanan }} @if ($pesanan->jarak_meter !== null)({{ $pesanan->jarak_meter }}m)@endif</div></div>
                    <div class="row mb-2"><div class="col-5 text-secondary">Status</div><div class="col-7">@include('partials.badge-status', ['status' => $pesanan->status_pesanan])</div></div>
                    <hr class="my-2">
                    <div class="row mb-2"><div class="col-5 text-secondary">Metode Bayar</div><div class="col-7 fw-semibold">{{ $pesanan->pembayaran?->metode_pembayaran }}</div></div>
                    <div class="row mb-2"><div class="col-5 text-secondary">Waktu Bayar</div><div class="col-7">{{ $pesanan->pembayaran?->tanggal_bayar?->format('d/m/Y H:i') ?: '-' }}</div></div>
                </div>
            </div>

            <div class="card no-print">
                <div class="card-header bg-white fw-semibold">Ubah Status</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('pesanan.status', $pesanan) }}" class="d-flex gap-2">
                        @csrf
                        @method('PUT')
                        <select name="status" class="form-select form-select-sm">
                            @foreach (App\Models\Pesanan::STATUS_PESANAN as $s)
                                <option value="{{ $s }}" {{ $pesanan->status_pesanan === $s ? 'selected' : '' }}>{{ $s }}</option>
                            @endforeach
                        </select>
                        <button class="btn btn-brand btn-sm">Simpan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
