@extends('layouts.app')

@section('title', 'Supplier')

@section('page', 'Manajemen Supplier')

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <h5 class="fw-bold mb-0">Daftar Supplier</h5>
        <div class="d-flex gap-2">
            <form method="GET" class="d-flex gap-2">
                <input type="search" name="cari" value="{{ $cari }}" class="form-control form-control-sm" placeholder="Cari supplier...">
                <button class="btn btn-outline-secondary btn-sm"><i class="bi bi-search"></i></button>
            </form>
            <a href="{{ route('supplier.create') }}" class="btn btn-brand btn-sm"><i class="bi bi-plus-lg"></i> Tambah</a>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width:80px;">ID</th>
                        <th>Nama Supplier</th>
                        <th>Jenis Pasokan</th>
                        <th>Peran</th>
                        <th class="text-center">Bahan Utama</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($supplier as $s)
                        <tr>
                            <td class="text-secondary">{{ $s->id_supplier }}</td>
                            <td class="fw-semibold">{{ $s->nama_supplier }}</td>
                            <td>{{ $s->jenis_pasokan }}</td>
                            <td>
                                @if ($s->peran === 'Utama')
                                    <span class="badge badge-status bg-primary">Utama</span>
                                @else
                                    <span class="badge badge-status bg-secondary">Cadangan</span>
                                @endif
                            </td>
                            <td class="text-center">{{ $s->bahan_utama_count }}</td>
                            <td class="text-end">
                                <a href="{{ route('supplier.edit', $s) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="{{ route('supplier.destroy', $s) }}" class="d-inline" data-confirm="Hapus supplier ini?">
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
        @if ($supplier->hasPages())
            <div class="card-footer bg-white">{{ $supplier->links() }}</div>
        @endif
    </div>
@endsection
