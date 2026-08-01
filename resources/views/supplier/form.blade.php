@extends('layouts.app')

@section('title', isset($supplier) ? 'Edit Supplier' : 'Tambah Supplier')

@section('page', isset($supplier) ? 'Edit Supplier' : 'Tambah Supplier')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <form method="POST" action="{{ isset($supplier) ? route('supplier.update', $supplier) : route('supplier.store') }}">
                        @csrf
                        @if (isset($supplier)) @method('PUT') @endif
                        <div class="mb-3">
                            <label class="form-label">Nama Supplier</label>
                            <input type="text" name="nama_supplier" class="form-control @error('nama_supplier') is-invalid @enderror"
                                   value="{{ old('nama_supplier', $supplier->nama_supplier ?? '') }}" required>
                            @error('nama_supplier')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Jenis Pasokan</label>
                            <input type="text" name="jenis_pasokan" class="form-control @error('jenis_pasokan') is-invalid @enderror"
                                   value="{{ old('jenis_pasokan', $supplier->jenis_pasokan ?? '') }}" required>
                            @error('jenis_pasokan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Peran</label>
                            <select name="peran" class="form-select">
                                @foreach (['Utama', 'Cadangan'] as $p)
                                    <option value="{{ $p }}" {{ old('peran', $supplier->peran ?? 'Utama') === $p ? 'selected' : '' }}>{{ $p }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('supplier.index') }}" class="btn btn-outline-secondary">Batal</a>
                            <button class="btn btn-brand">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
