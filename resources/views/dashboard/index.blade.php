@extends('layouts.app')

@section('title', 'Dashboard')

@section('page', 'Dashboard')

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
        <div>
            <h4 class="fw-bold mb-0">Selamat datang, {{ auth()->user()->nama_karyawan }}!</h4>
            <small class="text-secondary">Ringkasan penjualan hari ini &mdash; {{ \Illuminate\Support\Carbon::parse($tanggal)->translatedFormat('l, d F Y') }}</small>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="card">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="stat-icon brand-bg text-white"><i class="bi bi-receipt"></i></span>
                    <div>
                        <div class="text-secondary small">Pesanan Hari Ini</div>
                        <div class="fs-4 fw-bold">{{ $hariIni->jumlah_pesanan ?? 0 }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="stat-icon bg-success text-white"><i class="bi bi-cash-stack"></i></span>
                    <div>
                        <div class="text-secondary small">Penjualan Hari Ini</div>
                        <div class="fs-4 fw-bold">{{ \App\Support\Format::rupiah($hariIni->total_penjualan) }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="stat-icon {{ $labaHariIni >= 0 ? 'bg-success' : 'bg-danger' }} text-white"><i class="bi bi-graph-up-arrow"></i></span>
                    <div>
                        <div class="text-secondary small">Laba Hari Ini</div>
                        <div class="fs-4 fw-bold {{ $labaHariIni >= 0 ? 'text-success' : 'text-danger' }}">{{ \App\Support\Format::rupiah($labaHariIni) }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="stat-icon bg-accent text-white"><i class="bi bi-bicycle"></i></span>
                    <div>
                        <div class="text-secondary small">Ongkir Delivery</div>
                        <div class="fs-4 fw-bold">{{ \App\Support\Format::rupiah($hariIni->total_ongkir) }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="card">
                <div class="card-body text-center">
                    <div class="fs-3 fw-bold brand-text">{{ number_format($keseluruhan->total_pesanan) }}</div>
                    <div class="text-secondary small">Total Pesanan</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card">
                <div class="card-body text-center">
                    <div class="fs-3 fw-bold brand-text">{{ \App\Support\Format::rupiah($keseluruhan->total_penjualan) }}</div>
                    <div class="text-secondary small">Total Penjualan</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card">
                <div class="card-body text-center">
                    <div class="fs-3 fw-bold {{ $labaKeseluruhan >= 0 ? 'text-success' : 'text-danger' }}">{{ \App\Support\Format::rupiah($labaKeseluruhan) }}</div>
                    <div class="text-secondary small">Total Laba Bersih</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card">
                <div class="card-body text-center">
                    <div class="fs-3 fw-bold brand-text">{{ number_format($keseluruhan->total_pelanggan) }}</div>
                    <div class="text-secondary small">Pelanggan</div>
                </div>
            </div>
        </div>
    </div>

    @if ($rekomendasiRestock->isNotEmpty())
        <div class="card mb-4 border-warning">
            <div class="card-header bg-warning text-dark fw-semibold d-flex align-items-center gap-2">
                <i class="bi bi-exclamation-triangle-fill"></i>
                Stok Rendah & Rekomendasi Restock
                @if ($stokHabis > 0)
                    <span class="badge bg-danger ms-2">{{ $stokHabis }} habis</span>
                @endif
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Nama Bahan</th>
                            <th class="text-center">Stok</th>
                            <th class="text-center">Stok Min.</th>
                            <th>Satuan</th>
                            <th class="text-center">Sisa Waktu Habis</th>
                            <th class="text-center">Restok</th>
                            <th>Supplier</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rekomendasiRestock as $b)
                            <tr>
                                <td class="fw-semibold">{{ $b->nama_bahan }}</td>
                                <td class="text-center">{{ number_format($b->stok, 2) }}</td>
                                <td class="text-center">{{ number_format($b->stok_minimum, 2) }}</td>
                                <td>{{ $b->satuan }}</td>
                                <td class="text-center">
                                    @if ($b->stok <= 0)
                                        <span class="badge bg-danger">Habis</span>
                                    @elseif ($b->laju_konsumsi <= 0)
                                        <span class="text-secondary small">Tidak ada data</span>
                                    @elseif ($b->sisa_jam >= 24)
                                        <span class="fw-semibold text-success">
                                            {{ floor($b->sisa_jam / 24) }}h {{ $b->sisa_jam % 24 }}j
                                        </span>
                                    @elseif ($b->sisa_jam >= 1)
                                        <span class="fw-semibold text-warning">
                                            {{ $b->sisa_jam }}j {{ $b->sisa_menit }}m
                                        </span>
                                    @else
                                        <span class="fw-semibold text-danger">
                                            {{ $b->sisa_jam }}j {{ $b->sisa_menit }}m {{ $b->sisa_detik }}d
                                        </span>
                                    @endif
                                </td>
                                <td class="text-center fw-semibold text-primary">
                                    {{ $b->qty_rekomendasi > 0 ? $b->qty_rekomendasi . ' ' . $b->satuan : '-' }}
                                </td>
                                <td>
                                    @if ($b->supplier_prioritas)
                                        <small>{{ $b->supplier_prioritas->nama_supplier }}</small>
                                    @else
                                        <small class="text-secondary">-</small>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if ($b->stok <= 0)
                                        <span class="badge bg-danger">Habis</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Menipis</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if(auth()->user()->isOwner())
            <div class="card-footer bg-white">
                <a href="{{ route('bahan.index') }}" class="btn btn-sm btn-outline-warning">Kelola Stok Bahan Baku</a>
            </div>
            @endif
        </div>
    @endif

    @if ($kedaluwarsa3Hari->isNotEmpty())
        <div class="card mb-4 border-danger">
            <div class="card-header bg-danger text-white fw-semibold d-flex align-items-center gap-2">
                <i class="bi bi-clock-history"></i>
                Peringatan Kedaluwarsa (≤ 3 Hari)
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Nama Bahan</th>
                            <th class="text-center">Stok</th>
                            <th>Satuan</th>
                            <th>Tanggal Kedaluwarsa</th>
                            <th class="text-center">Sisa Hari</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($kedaluwarsa3Hari as $b)
                            <tr>
                                <td class="fw-semibold">{{ $b->nama_bahan }}</td>
                                <td class="text-center">{{ number_format($b->stok, 2) }}</td>
                                <td>{{ $b->satuan }}</td>
                                <td>{{ $b->tanggal_kedaluwarsa->format('d/m/Y') }}</td>
                                <td class="text-center">
                                    @php $sisaHari = now()->diffInDays($b->tanggal_kedaluwarsa, false); @endphp
                                    @if ($sisaHari < 0)
                                        <span class="badge bg-danger">Kedaluwarsa</span>
                                    @elseif ($sisaHari == 0)
                                        <span class="badge bg-danger">Hari Ini</span>
                                    @else
                                        <span class="badge bg-warning text-dark">{{ $sisaHari }} hari lagi</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if(auth()->user()->isOwner())
            <div class="card-footer bg-white">
                <a href="{{ route('bahan.index') }}" class="btn btn-sm btn-outline-danger">Kelola Bahan Baku</a>
            </div>
            @endif
        </div>
    @endif

    <div class="row g-3">
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-header bg-white fw-semibold">Penjualan 7 Hari Terakhir</div>
                <div class="card-body">
                    <canvas id="grafikPenjualan" height="120"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-header bg-white fw-semibold">Menu Terlaris</div>
                <div class="card-body">
                    @if ($menuTerlaris->isEmpty())
                        <p class="text-secondary text-center py-4">Belum ada penjualan.</p>
                    @else
                        @foreach ($menuTerlaris as $i => $m)
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <span class="fw-bold text-secondary" style="width:20px;">{{ $i + 1 }}</span>
                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between">
                                        <span class="small">{{ $m->nama_menu }}</span>
                                        <span class="small text-secondary">{{ $m->terjual }}x</span>
                                    </div>
                                    <div class="progress" style="height:6px;">
                                        <div class="progress-bar" role="progressbar"
                                             style="width: {{ $m->terjual / max($menuTerlaris->first()->terjual, 1) * 100 }}%; background:#C0392B;"></div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mt-0">
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header bg-white fw-semibold"><i class="bi bi-clock-history me-1"></i> Jam Ramai Hari Ini</div>
                <div class="card-body">
                    @if ($jamRamai->isEmpty())
                        <p class="text-secondary text-center py-4">Belum ada pesanan hari ini.</p>
                    @else
                        <canvas id="grafikJamRamai" height="150"></canvas>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header bg-white fw-semibold d-flex justify-content-between align-items-center">
                    Pesanan Terbaru
                    <a href="{{ route('pesanan.index') }}" class="btn btn-sm btn-outline-brand">Lihat semua</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Pelanggan</th>
                                <th>Jenis</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pesananTerbaru as $p)
                                <tr>
                                    <td><a href="{{ route('pesanan.show', $p) }}">#{{ $p->id_pesanan }}</a></td>
                                    <td>{{ $p->pelanggan?->nama_pelanggan }}</td>
                                    <td>{{ $p->jenis_pesanan }}</td>
                                    <td>{{ \App\Support\Format::rupiah($p->pembayaran?->total_bayar) }}</td>
                                    <td>
                                        @include('partials.badge-status', ['status' => $p->status_pesanan])
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-secondary py-4">Belum ada pesanan.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    <script>
        const ctx = document.getElementById('grafikPenjualan');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: @json($grafikTanggal),
                datasets: [{
                    label: 'Penjualan (Rp)',
                    data: @json($grafikNilai),
                    backgroundColor: 'rgba(192, 57, 43, 0.75)',
                    borderRadius: 6,
                }],
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    y: { ticks: { callback: (v) => 'Rp ' + v.toLocaleString('id-ID') } },
                },
            },
        });

        @if ($jamRamai->isNotEmpty())
        const ctxJam = document.getElementById('grafikJamRamai');
        new Chart(ctxJam, {
            type: 'bar',
            data: {
                labels: @json($jamRamaiLabel),
                datasets: [{
                    label: 'Jumlah Pesanan',
                    data: @json($jamRamaiData),
                    backgroundColor: 'rgba(243, 156, 18, 0.75)',
                    borderRadius: 6,
                }],
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, ticks: { stepSize: 1 } },
                },
            },
        });
        @endif
    </script>
@endpush
