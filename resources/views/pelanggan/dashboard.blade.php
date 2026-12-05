@extends('layouts.app')
@section('title', "Katalog Armada - Zu's Salvatore Car")

@push('styles')
<style>
    .hero-banner {
        background: linear-gradient(135deg, #0b0f19 0%, #1c2538 70%, #2c1e12 100%);
        border-radius: 16px;
        border: 1px solid rgba(212, 175, 55, 0.3);
    }
    .car-card {
        border: none;
        border-radius: 14px;
        overflow: hidden;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }
    .car-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.12) !important;
    }
    .price-pill {
        background: #0b0f19;
        color: #d4af37;
        font-weight: 700;
        padding: 6px 12px;
        border-radius: 8px;
        display: inline-block;
    }
</style>
@endpush

@section('content')
<div class="hero-banner text-white p-4 p-md-5 mb-4 shadow-sm">
    <div class="row align-items-center">
        <div class="col-md-8">
            <span class="badge bg-warning bg-opacity-25 text-gold mb-2 px-3 py-2 rounded-pill">
                <i class="bi bi-stars me-1"></i> ARMADA SIAP JALAN
            </span>
            <h2 class="font-luxury fw-bold mb-2">Pilih Kendaraan Terbaik Anda</h2>
            <p class="text-white-50 mb-0">
                Semua unit di Zu's Salvatore Car telah melalui inspeksi menyeluruh. Pilih tanggal sewa dan nikmati perjalanan Anda.
            </p>
        </div>
    </div>
</div>

@if($errors->any())
    <div class="alert alert-danger border-0 shadow-sm">
        <ul class="mb-0">@foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach</ul>
    </div>
@endif

<div class="row g-4">
    @forelse($kendaraans as $k)
    <div class="col-md-6 col-lg-4">
        <div class="card car-card shadow-sm h-100">
            <div class="position-relative">
                @if($k->gambar)
                    <img src="{{ asset('storage/' . $k->gambar) }}" class="card-img-top" style="height: 200px; object-fit: cover;">
                @else
                    <div class="bg-dark text-white-50 d-flex flex-column align-items-center justify-content-center" style="height: 200px;">
                        <i class="bi bi-car-front fs-1 mb-1 text-gold"></i>
                        <small>Foto Belum Tersedia</small>
                    </div>
                @endif
                <span class="position-absolute top-0 end-0 m-3 badge bg-success rounded-pill px-3 py-2 shadow-sm">
                    <i class="bi bi-check-circle me-1"></i> Tersedia
                </span>
            </div>

            <div class="card-body d-flex flex-column p-4">
                <div class="mb-3">
                    <small class="text-uppercase text-muted fw-semibold">{{ $k->merk }}</small>
                    <h5 class="card-title fw-bold mb-1">{{ $k->nama_kendaraan }}</h5>
                    <span class="badge bg-light text-dark border">
                        <i class="bi bi-upc-scan me-1"></i> {{ $k->plat_nomor }}
                    </span>
                </div>

                <div class="mb-3">
                    <div class="price-pill">
                        Rp {{ number_format($k->harga_sewa, 0, ',', '.') }} <span class="fw-normal small text-white-50">/ hari</span>
                    </div>
                </div>

                <form action="{{ route('pelanggan.sewa', $k->id) }}" method="POST" class="mt-auto pt-3 border-top">
                    @csrf
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small text-muted mb-1">Tgl Sewa</label>
                            <input type="date" name="tgl_sewa" class="form-control form-control-sm" min="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small text-muted mb-1">Rencana Kembali</label>
                            <input type="date" name="tgl_kembali_rencana" class="form-control form-control-sm" min="{{ date('Y-m-d', strtotime('+1 day')) }}" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-gold w-100 py-2 rounded-3">
                        <i class="bi bi-key-fill me-1"></i> Sewa Sekarang
                    </button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="card border-0 shadow-sm p-5 text-center">
            <i class="bi bi-car-front text-muted display-4 mb-3"></i>
            <h5 class="fw-bold">Belum Ada Armada Tersedia</h5>
            <p class="text-muted mb-0">Saat ini seluruh kendaraan sedang disewa. Silakan cek kembali nanti.</p>
        </div>
    </div>
    @endforelse
</div>
@endsection