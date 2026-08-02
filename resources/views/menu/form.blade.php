@extends('layouts.app')

@section('title', isset($menu) ? 'Edit Menu' : 'Tambah Menu')

@section('page', isset($menu) ? 'Edit Menu' : 'Tambah Menu')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <form method="POST" action="{{ isset($menu) ? route('menu.update', $menu) : route('menu.store') }}">
                        @csrf
                        @if (isset($menu)) @method('PUT') @endif
                        <div class="mb-3">
                            <label class="form-label">Nama Menu</label>
                            <input type="text" name="nama_menu" class="form-control @error('nama_menu') is-invalid @enderror"
                                   value="{{ old('nama_menu', $menu->nama_menu ?? '') }}" required>
                            @error('nama_menu')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Kategori</label>
                            <select name="id_kategori" class="form-select @error('id_kategori') is-invalid @enderror">
                                @foreach ($kategoriList as $k)
                                    <option value="{{ $k->id_kategori }}" {{ old('id_kategori', $menu->id_kategori ?? '') == $k->id_kategori ? 'selected' : '' }}>{{ $k->nama_kategori }}</option>
                                @endforeach
                            </select>
                            @error('id_kategori')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Harga Jual (Rp)</label>
                            <input type="number" step="500" min="0" name="harga" class="form-control @error('harga') is-invalid @enderror"
                                   value="{{ old('harga', $menu->harga ?? '') }}" required>
                            @error('harga')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Harga Modal (Rp)</label>
                            <input type="number" step="500" min="0" name="harga_modal" class="form-control @error('harga_modal') is-invalid @enderror"
                                   value="{{ old('harga_modal', $menu->harga_modal ?? '') }}" required>
                            @error('harga_modal')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-secondary">Biaya bahan baku per porsi untuk hitung laba.</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                @foreach (['Aktif', 'Nonaktif'] as $s)
                                    <option value="{{ $s }}" {{ old('status', $menu->status ?? 'Aktif') === $s ? 'selected' : '' }}>{{ $s }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('menu.index') }}" class="btn btn-outline-secondary">Batal</a>
                            <button class="btn btn-brand">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
