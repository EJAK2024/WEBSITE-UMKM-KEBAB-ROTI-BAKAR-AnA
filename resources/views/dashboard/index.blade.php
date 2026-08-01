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
                    <span class="stat-icon bg-accent text-white"><i class="bi bi-bicycle"></i></span>
                    <div>
                        <div class="text-secondary small">Ongkir Delivery</div>
                        <div class="fs-4 fw-bold">{{ \App\Support\Format::rupiah($hariIni->total_ongkir) }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="stat-icon bg-info text-white"><i class="bi bi-hourglass-split"></i></span>
                    <div>
                        <div class="text-secondary small">Sedang Diproses</div>
                        <div class="fs-4 fw-bold">{{ $hariIni->pesanan_proses ?? 0 }}</div>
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
                    <div class="fs-3 fw-bold brand-text">{{ $keseluruhan->total_menu }}</div>
                    <div class="text-secondary small">Menu Aktif</div>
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

    <div class="card mt-3">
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
                        <th>Waktu</th>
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
                            <td class="text-secondary small">{{ $p->tanggal_pesanan->format('d/m H:i') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-secondary py-4">Belum ada pesanan.</td></tr>
                    @endforelse
                </tbody>
            </table>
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
    </script>
@endpush
