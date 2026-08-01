@extends('layouts.app')

@section('title', 'Kategori')

@section('page', 'Manajemen Kategori')

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <h5 class="fw-bold mb-0">Kategori Menu</h5>
        <div class="d-flex gap-2">
            <form method="GET" class="d-flex gap-2">
                <input type="search" name="cari" value="{{ $cari }}" class="form-control form-control-sm" placeholder="Cari kategori...">
                <button class="btn btn-outline-secondary btn-sm"><i class="bi bi-search"></i></button>
            </form>
            <a href="{{ route('kategori.create') }}" class="btn btn-brand btn-sm"><i class="bi bi-plus-lg"></i> Tambah</a>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width:80px;">ID</th>
                        <th>Nama Kategori</th>
                        <th class="text-center">Jumlah Menu</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kategori as $k)
                        <tr>
                            <td class="text-secondary">{{ $k->id_kategori }}</td>
                            <td class="fw-semibold">{{ $k->nama_kategori }}</td>
                            <td class="text-center">{{ $k->menus_count }}</td>
                            <td class="text-end">
                                <a href="{{ route('kategori.edit', $k) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="{{ route('kategori.destroy', $k) }}" class="d-inline" data-confirm="Hapus kategori ini?">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-secondary py-5">Belum ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($kategori->hasPages())
            <div class="card-footer bg-white">{{ $kategori->links() }}</div>
        @endif
    </div>
@endsection
