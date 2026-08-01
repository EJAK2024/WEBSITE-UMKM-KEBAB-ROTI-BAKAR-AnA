@extends('layouts.app')

@section('title', isset($karyawan) ? 'Edit Karyawan' : 'Tambah Karyawan')

@section('page', isset($karyawan) ? 'Edit Karyawan' : 'Tambah Karyawan')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-body">
                    <form method="POST" action="{{ isset($karyawan) ? route('karyawan.update', $karyawan) : route('karyawan.store') }}">
                        @csrf
                        @if (isset($karyawan)) @method('PUT') @endif
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nama Karyawan</label>
                                <input type="text" name="nama_karyawan" class="form-control @error('nama_karyawan') is-invalid @enderror"
                                       value="{{ old('nama_karyawan', $karyawan->nama_karyawan ?? '') }}" required>
                                @error('nama_karyawan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">No. Telepon</label>
                                <input type="text" name="no_telepon" class="form-control"
                                       value="{{ old('no_telepon', $karyawan->no_telepon ?? '') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Username (untuk login)</label>
                                <input type="text" name="username" class="form-control @error('username') is-invalid @enderror"
                                       value="{{ old('username', $karyawan->username ?? '') }}" required>
                                @error('username')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">{{ isset($karyawan) ? 'Password Baru (kosongkan jika tidak diubah)' : 'Password' }}</label>
                                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                                       {{ isset($karyawan) ? '' : 'required' }}>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label">Jabatan</label>
                                <div class="d-flex flex-wrap gap-2">
                                    @php $jabatanTerpilih = isset($karyawan) ? $karyawan->jabatan->pluck('id_jabatan')->all() : []; @endphp
                                    @foreach ($jabatanList as $j)
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="checkbox" name="jabatan[]" value="{{ $j->id_jabatan }}" id="jab{{ $j->id_jabatan }}"
                                                   @if (in_array($j->id_jabatan, old('jabatan', $jabatanTerpilih))) checked @endif>
                                            <label class="form-check-label" for="jab{{ $j->id_jabatan }}">{{ $j->nama_jabatan }}</label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="{{ route('karyawan.index') }}" class="btn btn-outline-secondary">Batal</a>
                            <button class="btn btn-brand">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
