@extends('layouts.app')

@section('title', isset($bahan) ? 'Edit Bahan Baku' : 'Tambah Bahan Baku')

@section('page', isset($bahan) ? 'Edit Bahan Baku' : 'Tambah Bahan Baku')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <form method="POST" action="{{ isset($bahan) ? route('bahan.update', ['bahan' => $bahan, 'page' => request()->query('page', 1)]) : route('bahan.store') }}">
                        @csrf
                        @if (isset($bahan)) @method('PUT') @endif
                        <div class="mb-3">
                            <label class="form-label">Nama Bahan</label>
                            <input type="text" name="nama_bahan" class="form-control @error('nama_bahan') is-invalid @enderror"
                                   value="{{ old('nama_bahan', $bahan->nama_bahan ?? '') }}" required>
                            @error('nama_bahan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Satuan</label>
                            <input type="text" name="satuan" class="form-control @error('satuan') is-invalid @enderror"
                                   value="{{ old('satuan', $bahan->satuan ?? '') }}" required>
                            @error('satuan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Stok Saat Ini</label>
                                <input type="number" step="0.01" min="0" name="stok" class="form-control @error('stok') is-invalid @enderror"
                                       value="{{ old('stok', $bahan->stok ?? '0') }}" required>
                                @error('stok')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Stok Minimum</label>
                                <input type="number" step="0.01" min="0" name="stok_minimum" class="form-control @error('stok_minimum') is-invalid @enderror"
                                       value="{{ old('stok_minimum', $bahan->stok_minimum ?? '0') }}" required>
                                @error('stok_minimum')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Supplier Utama</label>
                            <select name="id_supplier_utama" class="form-select">
                                <option value="">— Tidak ada —</option>
                                @foreach ($supplierList as $s)
                                    <option value="{{ $s->id_supplier }}" {{ old('id_supplier_utama', $bahan->id_supplier_utama ?? '') == $s->id_supplier ? 'selected' : '' }}>{{ $s->nama_supplier }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Supplier Cadangan</label>
                            <select name="id_supplier_cadangan" class="form-select">
                                <option value="">— Tidak ada —</option>
                                @foreach ($supplierList as $s)
                                    <option value="{{ $s->id_supplier }}" {{ old('id_supplier_cadangan', $bahan->id_supplier_cadangan ?? '') == $s->id_supplier ? 'selected' : '' }}>{{ $s->nama_supplier }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tanggal Kedaluwarsa</label>
                            <input type="date" name="tanggal_kedaluwarsa" class="form-control @error('tanggal_kedaluwarsa') is-invalid @enderror"
                                   value="{{ old('tanggal_kedaluwarsa', $bahan?->tanggal_kedaluwarsa?->format('Y-m-d') ?? '') }}">
                            @error('tanggal_kedaluwarsa')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-secondary">Kosongkan jika tidak ada tanggal kedaluwarsa.</small>
                        </div>
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('bahan.index', ['page' => request()->query('page', 1)]) }}" class="btn btn-outline-secondary">Batal</a>
                            <button class="btn btn-brand">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
