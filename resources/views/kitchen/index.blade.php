@extends('layouts.app')

@section('title', 'Kitchen Display')

@section('page', 'Antrian Dapur')

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
        <div>
            <h5 class="fw-bold mb-0"><i class="bi bi-egg-fried me-2"></i>Antrian Pesanan Dapur</h5>
            <small class="text-secondary">Auto-refresh setiap 10 detik &mdash; {{ now()->format('d/m/Y H:i') }}</small>
        </div>
        <button class="btn btn-brand btn-sm" onclick="location.reload()">
            <i class="bi bi-arrow-clockwise me-1"></i>Refresh
        </button>
    </div>

    @if ($pesanan->isEmpty())
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="bi bi-check-circle text-success" style="font-size:3rem;"></i>
                <h5 class="mt-3 fw-semibold">Semua Pesanan Selesai</h5>
                <p class="text-secondary">Tidak ada pesanan yang perlu diproses saat ini.</p>
            </div>
        </div>
    @else
        <div class="row g-3">
            @foreach ($pesanan as $p)
                <div class="col-md-6 col-xl-4">
                    <div class="card border-primary h-100">
                        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                            <span class="fw-bold">#{{ $p->id_pesanan }}</span>
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge bg-light text-dark">{{ $p->jenis_pesanan }}</span>
                                <small>{{ $p->tanggal_pesanan->format('H:i') }}</small>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="mb-2">
                                <small class="text-secondary">Pelanggan:</small>
                                <span class="fw-semibold">{{ $p->pelanggan?->nama_pelanggan ?? '-' }}</span>
                            </div>
                            @if ($p->jenis_pesanan === 'Delivery' && $p->jarak_meter)
                                <div class="mb-2">
                                    <small class="text-secondary">Jarak:</small>
                                    <span>{{ $p->jarak_meter }} meter</span>
                                </div>
                            @endif
                            <hr class="my-2">
                            <div class="fw-semibold small mb-2">Item Pesanan:</div>
                            @foreach ($p->detail as $d)
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span>
                                        <span class="badge bg-primary rounded-pill">{{ $d->jumlah }}x</span>
                                        {{ $d->menu?->nama_menu }}
                                    </span>
                                </div>
                                @if ($d->menu?->bahanBaku->isNotEmpty())
                                    <div class="ms-4 mb-1">
                                        <small class="text-muted">
                                            @foreach ($d->menu->bahanBaku as $b)
                                                {{ $b->nama_bahan }}{{ $loop->last ? '' : ', ' }}
                                            @endforeach
                                        </small>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                        <div class="card-footer bg-white">
                            <form method="POST" action="{{ route('pesanan.status', $p) }}" class="d-flex gap-2">
                                @csrf @method('PUT')
                                <input type="hidden" name="status_pesanan" value="Selesai">
                                <button class="btn btn-success btn-sm flex-grow-1" onclick="return confirm('Tandai pesanan #{{ $p->id_pesanan }} selesai?')">
                                    <i class="bi bi-check-lg me-1"></i>Selesai
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    @if ($selesaiHariIni->isNotEmpty())
        <h6 class="fw-bold mt-4 mb-3 text-secondary"><i class="bi bi-check2-all me-1"></i>Selesai Hari Ini</h6>
        <div class="card">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Pelanggan</th>
                            <th>Jenis</th>
                            <th>Item</th>
                            <th>Waktu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($selesaiHariIni as $p)
                            <tr class="table-success">
                                <td class="fw-semibold">#{{ $p->id_pesanan }}</td>
                                <td>{{ $p->pelanggan?->nama_pelanggan ?? '-' }}</td>
                                <td>{{ $p->jenis_pesanan }}</td>
                                <td>
                                    @foreach ($p->detail as $d)
                                        {{ $d->jumlah }}x {{ $d->menu?->nama_menu }}{{ $loop->last ? '' : ', ' }}
                                    @endforeach
                                </td>
                                <td class="text-secondary small">{{ $p->tanggal_pesanan->format('H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection

@push('scripts')
    <script>
        setTimeout(function() { location.reload(); }, 10000);
    </script>
@endpush
