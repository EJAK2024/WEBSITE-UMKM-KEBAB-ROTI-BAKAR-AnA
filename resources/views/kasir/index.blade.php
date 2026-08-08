@extends('layouts.app')

@section('title', 'Kasir')

@section('page', 'Kasir')

@php
    $ongkirTarif = config('ongkir.jarak_biaya_per_500m');
    $ongkirGratisMinItem = config('ongkir.gratis_min_item');
@endphp

@section('content')
    <div class="row g-3">
        <div class="col-lg-7">
            <div class="card mb-3">
                <div class="card-body py-3">
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <input type="search" id="cariMenu" class="form-control form-control-sm" style="max-width:220px;" placeholder="Cari menu...">
                        <div class="btn-group btn-group-sm flex-wrap" id="filterKategori" role="group">
                            <input type="radio" class="btn-check" name="fKategori" id="katAll" value="" checked>
                            <label class="btn btn-outline-danger" for="katAll">Semua</label>
                            @foreach ($kategori as $k)
                                <input type="radio" class="btn-check" name="fKategori" id="kat{{ $k->id_kategori }}" value="{{ $k->id_kategori }}">
                                <label class="btn btn-outline-danger" for="kat{{ $k->id_kategori }}">{{ $k->nama_kategori }}</label>
                            @endforeach
                        </div>
                    </div>
                    <div class="row g-2" id="daftarMenu">
                        @foreach ($kategori as $k)
                            @foreach ($k->menus as $m)
                                <div class="col-6 col-md-4 menu-item"
                                     data-nama="{{ strtolower($m->nama_menu) }}"
                                     data-kategori="{{ $k->id_kategori }}">
                                    <div class="card menu-card h-100"
                                         data-id="{{ $m->id_menu }}"
                                         data-nama="{{ $m->nama_menu }}"
                                         data-harga="{{ $m->harga }}">
                                        <div class="card-body p-2 p-md-3 text-center">
                                            @php
                                                $namaKat = strtolower($k->nama_kategori);
                                                $img = str_contains($namaKat, 'kebab') ? 'images/kebab.png' : 'images/rotibakar.png';
                                            @endphp
                                            <img src="{{ asset($img) }}" alt="{{ $m->nama_menu }}" style="width:48px;height:48px;object-fit:cover;border-radius:8px;">
                                            <div class="small fw-semibold text-truncate mt-1" title="{{ $m->nama_menu }}">{{ $m->nama_menu }}</div>
                                            <div class="small text-secondary">{{ \App\Support\Format::rupiah($m->harga) }}</div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <form method="POST" action="{{ route('kasir.pesanan.store') }}" id="formPesanan">
                @csrf
                <div class="card mb-3">
                    <div class="card-header bg-white fw-semibold">Keranjang</div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-sm align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Menu</th>
                                        <th style="width:110px;">Jumlah</th>
                                        <th class="text-end">Subtotal</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody id="isiKeranjang">
                                    <tr id="keranjangKosong">
                                        <td colspan="4" class="text-center text-secondary py-4">
                                            <i class="bi bi-cart3 fs-3 d-block mb-1"></i>
                                            Keranjang masih kosong. Klik menu untuk menambahkan.
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="p-3 bg-light">
                            <div class="d-flex justify-content-between small mb-1">
                                <span class="text-secondary">Subtotal</span>
                                <span id="lblSubtotal">Rp 0</span>
                            </div>
                            <div class="d-flex justify-content-between small mb-1">
                                <span class="text-secondary">Ongkir</span>
                                <span id="lblOngkir">Rp 0</span>
                            </div>
                            <div class="d-flex justify-content-between fw-bold">
                                <span>Total</span>
                                <span id="lblTotal">Rp 0</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-header bg-white fw-semibold">Detail Pesanan</div>
                    <div class="card-body">
                        @if ($errors->any())
                            <div class="alert alert-danger py-2 small">
                                <ul class="mb-0 ps-3">
                                    @foreach ($errors->all() as $err)
                                        <li>{{ $err }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Jenis Pesanan</label>
                            <div class="d-flex gap-2" id="pilihJenis">
                                @foreach (App\Models\Pesanan::JENIS_PESANAN as $jenis)
                                    <input type="radio" class="btn-check" name="jenis_pesanan" id="jenis{{ str_replace(' ', '', $jenis) }}"
                                           value="{{ $jenis }}" {{ old('jenis_pesanan', 'Take Away') === $jenis ? 'checked' : '' }}>
                                    <label class="btn btn-outline-danger btn-sm" for="jenis{{ str_replace(' ', '', $jenis) }}">{{ $jenis }}</label>
                                @endforeach
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Pelanggan</label>
                            <select name="id_pelanggan" id="pilihPelanggan" class="form-select">
                                <option value="">— Pelanggan baru —</option>
                                @foreach ($pelanggan as $p)
                                    <option value="{{ $p->id_pelanggan }}" data-jarak="{{ (float) $p->jarak_meter }}" {{ old('id_pelanggan') == $p->id_pelanggan ? 'selected' : '' }}>
                                        {{ $p->nama_pelanggan }} @if ($p->no_telepon)({{ $p->no_telepon }})@endif
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div id="blokJarak" class="mb-3" style="{{ old('jenis_pesanan', 'Take Away') === 'Delivery' ? '' : 'display:none;' }}">
                            <label class="form-label small fw-semibold">Jarak (meter)
                                <span class="text-secondary fw-normal">— wajib utk Delivery</span>
                            </label>
                            <input type="number" step="100" min="0" name="jarak_km" id="jarakKm" class="form-control form-control-sm" value="{{ old('jarak_km') }}">
                            <small class="text-secondary">Gratis ongkir jika qty &ge; {{ $ongkirGratisMinItem }} item & jarak &le; {{ $ongkirGratisMaxJarak }}m. Jarak &gt; {{ $ongkirGratisMaxJarak }}m: {{ \App\Support\Format::rupiah($ongkirTarif) }} per 500m.</small>
                        </div>

                        <div id="blokPelangganBaru" class="border rounded-3 p-3 bg-light mb-3">
                            <div class="row g-2">
                                <div class="col-12">
                                    <label class="form-label small">Nama Pelanggan *</label>
                                    <input type="text" name="pelanggan_baru[nama_pelanggan]" class="form-control form-control-sm" value="{{ old('pelanggan_baru.nama_pelanggan') }}">
                                </div>
                                <div class="col-6">
                                    <label class="form-label small">No. Telepon</label>
                                    <input type="text" name="pelanggan_baru[no_telepon]" class="form-control form-control-sm" value="{{ old('pelanggan_baru.no_telepon') }}">
                                </div>
                                <div class="col-12">
                                    <label class="form-label small">Alamat</label>
                                    <textarea name="pelanggan_baru[alamat]" rows="2" class="form-control form-control-sm">{{ old('pelanggan_baru.alamat') }}</textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Metode Pembayaran</label>
                                <select name="metode_pembayaran" id="metodeBayar" class="form-select">
                                    @foreach (App\Models\Pembayaran::METODE_PEMBAYARAN as $metode)
                                        <option value="{{ $metode }}" {{ old('metode_pembayaran', 'Tunai') === $metode ? 'selected' : '' }}>{{ $metode }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6" id="blokUang">
                                <label class="form-label small fw-semibold">Uang Dibayar</label>
                                <input type="number" step="500" min="0" name="uang_dibayar" id="uangDibayar" class="form-control" value="{{ old('uang_dibayar') }}">
                            </div>
                        </div>

                        <div class="alert alert-info py-2 small mb-0">
                            <i class="bi bi-info-circle me-1"></i>
                            Delivery: Gratis ongkir jika qty &ge; {{ $ongkirGratisMinItem }} item & jarak &le; {{ $ongkirGratisMaxJarak }}m.
                            Jarak &gt; {{ $ongkirGratisMaxJarak }}m: {{ \App\Support\Format::rupiah($ongkirTarif) }} per 500m.
                        </div>
                    </div>
                    <div class="card-footer bg-white">
                        <button class="btn btn-brand w-100 fw-semibold py-2">
                            <i class="bi bi-check-lg me-1"></i>Buat Pesanan & Bayar
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/kasir.js') }}?v={{ filemtime(public_path('js/kasir.js')) }}"></script>
@endpush
