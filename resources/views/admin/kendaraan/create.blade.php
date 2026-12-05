@extends('layouts.app')
@section('title', "Tambah Kendaraan - Zu's Salvatore Car")

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header bg-dark text-white py-3 px-4 border-bottom border-warning">
                <h5 class="font-luxury text-gold fw-bold mb-0">
                    <i class="bi bi-plus-circle me-2"></i>Tambah Kendaraan Baru
                </h5>
            </div>
            <div class="card-body p-4">
                @if($errors->any())
                    <div class="alert alert-danger border-0 shadow-sm small">
                        <ul class="mb-0 ps-3">@foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach</ul>
                    </div>
                @endif

                <form action="{{ route('kendaraan.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-secondary">Kode Kendaraan</label>
                            <input type="text" name="kode_kendaraan" class="form-control py-2" placeholder="Contoh: KND-004" value="{{ old('kode_kendaraan') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-secondary">Plat Nomor</label>
                            <input type="text" name="plat_nomor" class="form-control py-2" placeholder="Contoh: B 1122 XYZ" value="{{ old('plat_nomor') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-secondary">Nama Kendaraan</label>
                            <input type="text" name="nama_kendaraan" class="form-control py-2" placeholder="Contoh: Pajero Sport Dakar" value="{{ old('nama_kendaraan') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-secondary">Merk</label>
                            <input type="text" name="merk" class="form-control py-2" placeholder="Contoh: Mitsubishi" value="{{ old('merk') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-secondary">Harga Sewa per Hari (Rp)</label>
                            <input type="number" name="harga_sewa" class="form-control py-2" placeholder="Contoh: 850000" value="{{ old('harga_sewa') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-secondary">Foto Kendaraan (Opsional)</label>
                            <input type="file" name="gambar" class="form-control py-2" accept="image/*">
                        </div>
                    </div>

                    <div class="d-flex gap-2 pt-3 border-top">
                        <button type="submit" class="btn btn-gold rounded-pill px-4 py-2">
                            <i class="bi bi-save me-1"></i> Simpan Kendaraan
                        </button>
                        <a href="{{ route('kendaraan.index') }}" class="btn btn-light border rounded-pill px-4 py-2">
                            Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection