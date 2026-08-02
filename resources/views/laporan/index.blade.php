@extends('layouts.app')

@section('title', 'Laporan')

@section('page', 'Laporan Penjualan')

@section('content')
    <div class="card mb-3">
        <div class="card-body py-3">
            <form method="GET" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small">Dari</label>
                    <input type="date" name="dari" value="{{ $dari }}" class="form-control form-control-sm">
                </div>
                <div class="col-md-3">
                    <label class="form-label small">Sampai</label>
                    <input type="date" name="sampai" value="{{ $sampai }}" class="form-control form-control-sm">
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button class="btn btn-brand btn-sm flex-grow-1"><i class="bi bi-search"></i> Tampilkan</button>
                    <button type="button" class="btn btn-outline-secondary btn-sm" onclick="window.print()"><i class="bi bi-printer"></i></button>
                </div>
            </form>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-2">
            <div class="card"><div class="card-body text-center">
                <div class="fs-4 fw-bold brand-text">{{ number_format($ringkasan->jumlah_pesanan ?? 0) }}</div>
                <div class="small text-secondary">Pesanan</div>
            </div></div>
        </div>
        <div class="col-6 col-xl-2">
            <div class="card"><div class="card-body text-center">
                <div class="fs-4 fw-bold brand-text">{{ \App\Support\Format::rupiah($ringkasan->total_penjualan ?? 0) }}</div>
                <div class="small text-secondary">Penjualan</div>
            </div></div>
        </div>
        <div class="col-6 col-xl-2">
            <div class="card"><div class="card-body text-center">
                <div class="fs-4 fw-bold text-danger">{{ \App\Support\Format::rupiah($totalHpp ?? 0) }}</div>
                <div class="small text-secondary">HPP (Modal)</div>
            </div></div>
        </div>
        <div class="col-6 col-xl-2">
            <div class="card"><div class="card-body text-center">
                <div class="fs-4 fw-bold {{ ($laba ?? 0) >= 0 ? 'text-success' : 'text-danger' }}">{{ \App\Support\Format::rupiah($laba ?? 0) }}</div>
                <div class="small text-secondary">Laba Bersih</div>
            </div></div>
        </div>
        <div class="col-6 col-xl-2">
            <div class="card"><div class="card-body text-center">
                <div class="fs-4 fw-bold text-warning">{{ $ringkasan->take_away ?? 0 }}</div>
                <div class="small text-secondary">Take Away</div>
            </div></div>
        </div>
        <div class="col-6 col-xl-2">
            <div class="card"><div class="card-body text-center">
                <div class="fs-4 fw-bold text-success">{{ $ringkasan->delivery ?? 0 }}</div>
                <div class="small text-secondary">Delivery</div>
            </div></div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header bg-white fw-semibold">Menu Terlaris</div>
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Menu</th>
                                <th>Kategori</th>
                                <th class="text-center">Terjual</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($menuTerlaris as $i => $m)
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td class="fw-semibold">{{ $m->nama_menu }}</td>
                                    <td class="small text-secondary">{{ $m->nama_kategori }}</td>
                                    <td class="text-center">{{ $m->jumlah_terjual }}</td>
                                    <td class="text-end">{{ \App\Support\Format::rupiah($m->total_penjualan) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-secondary py-4">Tidak ada data.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card h-100 mb-3">
                <div class="card-header bg-white fw-semibold">Metode Pembayaran</div>
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Metode</th>
                                <th class="text-center">Jumlah</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($metodeBayar as $m)
                                <tr>
                                    <td>{{ $m->metode_pembayaran }}</td>
                                    <td class="text-center">{{ $m->jumlah }}</td>
                                    <td class="text-end">{{ \App\Support\Format::rupiah($m->total) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-secondary py-4">Tidak ada data.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-white fw-semibold">Penjualan per Hari</div>
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Tanggal</th>
                                <th class="text-center">Pesanan</th>
                                <th class="text-end">Penjualan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($perHari as $h)
                                <tr>
                                    <td>{{ \Illuminate\Support\Carbon::parse($h->tanggal)->translatedFormat('l, d M Y') }}</td>
                                    <td class="text-center">{{ $h->jumlah_pesanan }}</td>
                                    <td class="text-end">{{ \App\Support\Format::rupiah($h->total_penjualan) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-secondary py-4">Tidak ada data.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
