@extends('layouts.app')

@section('title', 'Jabatan')

@section('page', 'Manajemen Jabatan')

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <h5 class="fw-bold mb-0">Daftar Jabatan</h5>
        <div class="d-flex gap-2">
            <form method="GET" class="d-flex gap-2">
                <input type="search" name="cari" value="{{ $cari }}" class="form-control form-control-sm" placeholder="Cari jabatan...">
                <button class="btn btn-outline-secondary btn-sm"><i class="bi bi-search"></i></button>
            </form>
            <a href="{{ route('jabatan.create') }}" class="btn btn-brand btn-sm"><i class="bi bi-plus-lg"></i> Tambah</a>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width:80px;">ID</th>
                        <th>Nama Jabatan</th>
                        <th class="text-center">Jumlah Karyawan</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($jabatan as $j)
                        <tr>
                            <td class="text-secondary">{{ $j->id_jabatan }}</td>
                            <td class="fw-semibold">{{ $j->nama_jabatan }}</td>
                            <td class="text-center">{{ $j->karyawan_count }}</td>
                            <td class="text-end">
                                <a href="{{ route('jabatan.edit', $j) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="{{ route('jabatan.destroy', $j) }}" class="d-inline" data-confirm="Hapus jabatan ini?">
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
        @if ($jabatan->hasPages())
            <div class="card-footer bg-white">{{ $jabatan->links() }}</div>
        @endif
    </div>
@endsection
