@extends('layouts.app')

@section('title', 'Karyawan')

@section('page', 'Manajemen Karyawan')

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <h5 class="fw-bold mb-0">Daftar Karyawan</h5>
        <div class="d-flex gap-2">
            <form method="GET" class="d-flex gap-2">
                <input type="search" name="cari" value="{{ $cari }}" class="form-control form-control-sm" placeholder="Cari karyawan...">
                <button class="btn btn-outline-secondary btn-sm"><i class="bi bi-search"></i></button>
            </form>
            <a href="{{ route('karyawan.create') }}" class="btn btn-brand btn-sm"><i class="bi bi-plus-lg"></i> Tambah</a>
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
                        <th>Username</th>
                        <th>Jabatan</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($karyawan as $k)
                        <tr>
                            <td class="text-secondary">{{ $k->id_karyawan }}</td>
                            <td class="fw-semibold">{{ $k->nama_karyawan }}</td>
                            <td>{{ $k->no_telepon ?: '-' }}</td>
                            <td>{{ $k->username ?: '-' }}</td>
                            <td>
                                @foreach ($k->jabatan as $j)
                                    <span class="badge badge-status bg-secondary">{{ $j->nama_jabatan }}</span>
                                @endforeach
                                @if ($k->jabatan->isEmpty())<span class="text-secondary small">-</span>@endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('karyawan.edit', $k) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="{{ route('karyawan.destroy', $k) }}" class="d-inline" data-confirm="Hapus karyawan ini?">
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
        @if ($karyawan->hasPages())
            <div class="card-footer bg-white">{{ $karyawan->links() }}</div>
        @endif
    </div>
@endsection
