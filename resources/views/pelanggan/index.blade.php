@extends('layouts.app')

@section('title', 'Pelanggan')

@section('page', 'Manajemen Pelanggan')

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <h5 class="fw-bold mb-0">Daftar Pelanggan</h5>
        <div class="d-flex gap-2">
            <form method="GET" class="d-flex gap-2">
                <input type="search" name="cari" value="{{ $cari }}" class="form-control form-control-sm" placeholder="Cari pelanggan...">
                <button class="btn btn-outline-secondary btn-sm"><i class="bi bi-search"></i></button>
            </form>
            <a href="{{ route('pelanggan.create') }}" class="btn btn-brand btn-sm"><i class="bi bi-plus-lg"></i> Tambah</a>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width:80px;">ID</th>
                        <th>Nama</th>
                        <th>No. Telepon</th>
                        <th>Alamat</th>
                        <th class="text-end">Jarak</th>
                        <th class="text-center">Total Pesanan</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pelanggan as $p)
                        <tr>
                            <td class="text-secondary">{{ $p->id_pelanggan }}</td>
                            <td class="fw-semibold">{{ $p->nama_pelanggan }}</td>
                            <td>{{ $p->no_telepon ?: '-' }}</td>
                            <td class="text-secondary small">{{ $p->alamat ?: '-' }}</td>
                            <td class="text-end">{{ $p->jarak_meter > 0 ? number_format((float) $p->jarak_meter, 0, ',', '.') . ' m' : '-' }}</td>
                            <td class="text-center">{{ $p->pesanan_count }}</td>
                            <td class="text-end">
                                <a href="{{ route('pelanggan.edit', $p) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="{{ route('pelanggan.destroy', $p) }}" class="d-inline" data-confirm="Hapus pelanggan ini?">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-secondary py-5">Belum ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($pelanggan->hasPages())
            <div class="card-footer bg-white">{{ $pelanggan->links() }}</div>
        @endif
    </div>
@endsection
