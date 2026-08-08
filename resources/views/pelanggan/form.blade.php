@extends('layouts.app')

@section('title', isset($pelanggan) ? 'Edit Pelanggan' : 'Tambah Pelanggan')

@section('page', isset($pelanggan) ? 'Edit Pelanggan' : 'Tambah Pelanggan')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <form method="POST" action="{{ isset($pelanggan) ? route('pelanggan.update', $pelanggan) : route('pelanggan.store') }}">
                        @csrf
                        @if (isset($pelanggan)) @method('PUT') @endif
                        <div class="mb-3">
                            <label class="form-label">Nama Pelanggan</label>
                            <input type="text" name="nama_pelanggan" class="form-control @error('nama_pelanggan') is-invalid @enderror"
                                   value="{{ old('nama_pelanggan', $pelanggan->nama_pelanggan ?? '') }}" required>
                            @error('nama_pelanggan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">No. Telepon</label>
                            <input type="text" name="no_telepon" class="form-control"
                                   value="{{ old('no_telepon', $pelanggan->no_telepon ?? '') }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Alamat</label>
                            <textarea name="alamat" rows="3" class="form-control">{{ old('alamat', $pelanggan->alamat ?? '') }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Jarak (meter)</label>
                            <input type="number" step="100" min="0" name="jarak_meter" class="form-control"
                                   value="{{ old('jarak_meter', $pelanggan->jarak_meter ?? '') }}">
                            <small class="text-secondary">Jarak toko ke alamat pelanggan. Dipakai untuk menghitung ongkir delivery otomatis.</small>
                        </div>
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('pelanggan.index') }}" class="btn btn-outline-secondary">Batal</a>
                            <button class="btn btn-brand">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
