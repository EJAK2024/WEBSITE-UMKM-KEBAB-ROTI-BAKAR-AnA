@extends('layouts.app')

@section('title', 'Pesanan')

@section('page', 'Riwayat Pesanan')

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <h5 class="fw-bold mb-0">Riwayat Pesanan</h5>
        <a href="{{ route('kasir') }}" class="btn btn-brand btn-sm"><i class="bi bi-plus-lg me-1"></i>Buat Pesanan</a>
    </div>

    <div class="card mb-3">
        <div class="card-body py-3">
            <form method="GET" class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small">Cari</label>
                    <input type="search" name="cari" value="{{ $cari }}" class="form-control form-control-sm" placeholder="No. pesanan / nama pelanggan">
                </div>
                <div class="col-md-2">
                    <label class="form-label small">Status</label>
                    <select name="status" class="form-select form-select-sm">
                        <option value="">Semua</option>
                        @foreach (App\Models\Pesanan::STATUS_PESANAN as $s)
                            <option value="{{ $s }}" {{ $statusPilihan === $s ? 'selected' : '' }}>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small">Jenis</label>
                    <select name="jenis" class="form-select form-select-sm">
                        <option value="">Semua</option>
                        @foreach (App\Models\Pesanan::JENIS_PESANAN as $j)
                            <option value="{{ $j }}" {{ $jenisPilihan === $j ? 'selected' : '' }}>{{ $j }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small">Tanggal</label>
                    <input type="date" name="tanggal" value="{{ $tanggal }}" class="form-control form-control-sm">
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button class="btn btn-brand btn-sm flex-grow-1"><i class="bi bi-search"></i> Filter</button>
                    <a href="{{ route('pesanan.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No.</th>
                        <th>Pesanan</th>
                        <th>Tanggal</th>
                        <th>Pelanggan</th>
                        <th>Kasir</th>
                        <th>Jenis</th>
                        <th class="text-center">Item</th>
                        <th class="text-end">Total</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pesanan as $p)
                        <tr>
                            <td class="text-secondary">{{ ($pesanan->currentPage() - 1) * $pesanan->perPage() + $loop->iteration }}</td>
                            <td><a href="{{ route('pesanan.show', $p) }}" class="fw-semibold brand-text">#{{ $p->id_pesanan }}</a></td>
                            <td class="small text-secondary">{{ $p->tanggal_pesanan->format('d/m/Y H:i') }}</td>
                            <td>{{ $p->pelanggan?->nama_pelanggan }}</td>
                            <td class="small">{{ $p->karyawan?->nama_karyawan }}</td>
                            <td>{{ $p->jenis_pesanan }}@if ($p->jarak_meter !== null) <small class="text-secondary">({{ $p->jarak_meter }}m)</small>@endif</td>
                            <td class="text-center">{{ $p->total_item }}</td>
                            <td class="text-end fw-semibold">{{ \App\Support\Format::rupiah($p->pembayaran?->total_bayar) }}</td>
                            <td>@include('partials.badge-status', ['status' => $p->status_pesanan])</td>
                            <td class="text-end">
                                <a href="{{ route('pesanan.show', $p) }}" class="btn btn-sm btn-outline-brand"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('pesanan.struk', $p) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-printer"></i></a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="10" class="text-center text-secondary py-5">Tidak ada pesanan ditemukan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($pesanan->hasPages())
            <div class="card-footer bg-white">
                {{ $pesanan->links() }}
            </div>
        @endif
    </div>
@endsection
