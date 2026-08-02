@extends('layouts.app')

@section('title', 'Bahan Baku')

@section('page', 'Manajemen Bahan Baku')

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <h5 class="fw-bold mb-0">Daftar Bahan Baku</h5>
        <div class="d-flex gap-2">
            <form method="GET" class="d-flex gap-2">
                <input type="search" name="cari" value="{{ $cari }}" class="form-control form-control-sm" placeholder="Cari bahan...">
                <button class="btn btn-outline-secondary btn-sm"><i class="bi bi-search"></i></button>
            </form>
            <a href="{{ route('bahan.create') }}" class="btn btn-brand btn-sm"><i class="bi bi-plus-lg"></i> Tambah</a>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width:80px;">ID</th>
                        <th>Nama Bahan</th>
                        <th>Satuan</th>
                        <th class="text-center">Stok</th>
                        <th class="text-center">Stok Minimum</th>
                        <th class="text-center">Status</th>
                        <th>Supplier Utama</th>
                        <th>Supplier Cadangan</th>
                        <th>Kedaluwarsa</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bahan as $b)
                        <tr>
                            <td class="text-secondary">{{ $b->id_bahan }}</td>
                            <td class="fw-semibold">{{ $b->nama_bahan }}</td>
                            <td>{{ $b->satuan }}</td>
                            <td class="text-center">{{ number_format($b->stok, 2) }}</td>
                            <td class="text-center">{{ number_format($b->stok_minimum, 2) }}</td>
                            <td class="text-center">
                                @if ($b->stok <= 0)
                                    <span class="badge bg-danger">Habis</span>
                                @elseif ($b->stok <= $b->stok_minimum)
                                    <span class="badge bg-warning text-dark">Menipis</span>
                                @else
                                    <span class="badge bg-success">Aman</span>
                                @endif
                            </td>
                            <td>{{ $b->supplierUtama?->nama_supplier ?: '-' }}</td>
                            <td>{{ $b->supplierCadangan?->nama_supplier ?: '-' }}</td>
                            <td>
                                @if ($b->tanggal_kedaluwarsa)
                                    @php $sisaHari = now()->diffInDays($b->tanggal_kedaluwarsa, false); @endphp
                                    @if ($sisaHari < 0)
                                        <span class="badge bg-danger">{{ $b->tanggal_kedaluwarsa->format('d/m/Y') }} (Lewat)</span>
                                    @elseif ($sisaHari <= 3)
                                        <span class="badge bg-warning text-dark">{{ $b->tanggal_kedaluwarsa->format('d/m/Y') }}</span>
                                    @else
                                        <span class="text-secondary">{{ $b->tanggal_kedaluwarsa->format('d/m/Y') }}</span>
                                    @endif
                                @else
                                    <span class="text-secondary">—</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('bahan.edit', ['bahan' => $b, 'page' => $bahan->currentPage()]) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="{{ route('bahan.destroy', $b) }}" class="d-inline" data-confirm="Hapus bahan baku ini?">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="10" class="text-center text-secondary py-5">Belum ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($bahan->hasPages())
            <div class="card-footer bg-white">{{ $bahan->links() }}</div>
        @endif
    </div>
@endsection

@push('scripts')
    <script>
        window.addEventListener('pageshow', function(e) {
            if (e.persisted) {
                window.location.reload(true);
            }
        });
    </script>
@endpush
