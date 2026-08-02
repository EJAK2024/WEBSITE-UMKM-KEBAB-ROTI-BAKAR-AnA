@extends('layouts.app')

@section('title', 'Menu')

@section('page', 'Manajemen Menu')

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <h5 class="fw-bold mb-0">Daftar Menu</h5>
        <div class="d-flex gap-2">
            <form method="GET" class="d-flex gap-2 flex-wrap">
                <input type="search" name="cari" value="{{ $cari }}" class="form-control form-control-sm" style="max-width:180px;" placeholder="Cari menu...">
                <select name="kategori" class="form-select form-select-sm" style="max-width:150px;">
                    <option value="">Semua kategori</option>
                    @foreach ($kategoriList as $k)
                        <option value="{{ $k->id_kategori }}" {{ $kategoriPilihan == $k->id_kategori ? 'selected' : '' }}>{{ $k->nama_kategori }}</option>
                    @endforeach
                </select>
                <select name="status" class="form-select form-select-sm" style="max-width:130px;">
                    <option value="">Semua status</option>
                    <option value="Aktif" {{ $statusPilihan === 'Aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="Nonaktif" {{ $statusPilihan === 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>
                <button class="btn btn-outline-secondary btn-sm"><i class="bi bi-search"></i></button>
            </form>
            <a href="{{ route('menu.create') }}" class="btn btn-brand btn-sm"><i class="bi bi-plus-lg"></i> Tambah</a>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width:80px;">ID</th>
                        <th>Nama Menu</th>
                        <th>Kategori</th>
                        <th class="text-end">Harga Jual</th>
                        <th class="text-end">Harga Modal</th>
                        <th class="text-end">Laba/pcs</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($menu as $m)
                        <tr>
                            <td class="text-secondary">{{ $m->id_menu }}</td>
                            <td class="fw-semibold">{{ $m->nama_menu }}</td>
                            <td>{{ $m->kategori?->nama_kategori }}</td>
                            <td class="text-end">{{ \App\Support\Format::rupiah($m->harga) }}</td>
                            <td class="text-end">{{ \App\Support\Format::rupiah($m->harga_modal) }}</td>
                            <td class="text-end fw-semibold {{ ($m->harga - $m->harga_modal) > 0 ? 'text-success' : 'text-danger' }}">
                                {{ \App\Support\Format::rupiah($m->harga - $m->harga_modal) }}
                            </td>
                            <td>
                                @if ($m->status === 'Aktif')
                                    <span class="badge badge-status bg-success">Aktif</span>
                                @else
                                    <span class="badge badge-status bg-secondary">Nonaktif</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('menu.edit', $m) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="{{ route('menu.destroy', $m) }}" class="d-inline" data-confirm="Hapus menu ini?">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-secondary py-5">Belum ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($menu->hasPages())
            <div class="card-footer bg-white">{{ $menu->links() }}</div>
        @endif
    </div>
@endsection
