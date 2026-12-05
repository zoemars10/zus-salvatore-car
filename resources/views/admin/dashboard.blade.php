@extends('layouts.app')
@section('title', "Dashboard Admin - Zu's Salvatore Car")

@push('styles')
<style>
    .admin-hero {
        background: linear-gradient(135deg, #0b0f19 0%, #1a2235 65%, #2c1e12 100%);
        border-radius: 16px;
        border: 1px solid rgba(212, 175, 55, 0.35);
    }
    .stat-card, .menu-card {
        border: none;
        border-radius: 14px;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }
    .stat-card:hover, .menu-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.1) !important;
    }
    .icon-box {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
    }
</style>
@endpush

@section('content')
<div class="admin-hero text-white p-4 p-md-5 mb-4 shadow-sm">
    <span class="badge bg-warning bg-opacity-25 text-gold px-3 py-2 rounded-pill mb-2">
        <i class="bi bi-shield-lock-fill me-1"></i> PANEL ADMINISTRATOR
    </span>
    <h2 class="font-luxury fw-bold mb-2">Selamat Datang, {{ Auth::user()->name }}</h2>
    <p class="text-white-50 mb-0">
        Ringkasan operasional armada, transaksi aktif, dan total pendapatan Zu's Salvatore Car.
    </p>
</div>

{{-- 4 Kartu Statistik --}}
<div class="row g-3 mb-4">
    <div class="col-md-6 col-lg-3">
        <div class="card stat-card shadow-sm p-3 h-100">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <small class="text-muted fw-semibold">Total Armada</small>
                    <h3 class="fw-bold mb-0 mt-1">{{ $totalKendaraan }}</h3>
                </div>
                <div class="icon-box bg-dark text-gold">
                    <i class="bi bi-car-front-fill"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="card stat-card shadow-sm p-3 h-100">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <small class="text-muted fw-semibold">Unit Tersedia</small>
                    <h3 class="fw-bold text-success mb-0 mt-1">{{ $kendaraanTersedia }}</h3>
                </div>
                <div class="icon-box bg-success bg-opacity-10 text-success">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="card stat-card shadow-sm p-3 h-100">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <small class="text-muted fw-semibold">Sedang Disewa</small>
                    <h3 class="fw-bold text-warning mb-0 mt-1">{{ $sedangDisewa }}</h3>
                </div>
                <div class="icon-box bg-warning bg-opacity-25 text-dark">
                    <i class="bi bi-key-fill"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="card stat-card shadow-sm p-3 h-100 bg-dark text-white border border-warning border-opacity-50">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <small class="text-white-50 fw-semibold">Total Pendapatan</small>
                    <h5 class="fw-bold text-gold mb-0 mt-1">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h5>
                </div>
                <div class="icon-box bg-warning bg-opacity-25 text-gold">
                    <i class="bi bi-cash-stack"></i>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Akses Cepat --}}
<div class="row g-4">
    <div class="col-md-4">
        <div class="card menu-card shadow-sm h-100 p-3">
            <div class="card-body">
                <h5 class="fw-bold mb-1">Kelola Armada</h5>
                <p class="text-muted small mb-4">Tambah unit baru, perbarui harga sewa, foto, dan status kendaraan.</p>
                <a href="{{ route('kendaraan.index') }}" class="btn btn-gold btn-sm rounded-pill px-4">
                    Data Kendaraan <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card menu-card shadow-sm h-100 p-3">
            <div class="card-body">
                <h5 class="fw-bold mb-1">Transaksi & Denda</h5>
                <p class="text-muted small mb-4">Proses pengembalian kendaraan dan kalkulasi denda bertingkat otomatis.</p>
                <a href="{{ route('admin.transaksi.index') }}" class="btn btn-dark btn-sm rounded-pill px-4">
                    Data Transaksi <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card menu-card shadow-sm h-100 p-3">
            <div class="card-body">
                <h5 class="fw-bold mb-1">Laporan & Export PDF</h5>
                <p class="text-muted small mb-4">Filter riwayat transaksi berdasarkan tanggal dan cetak laporan PDF.</p>
                <a href="{{ route('admin.laporan.index') }}" class="btn btn-outline-danger btn-sm rounded-pill px-4">
                    <i class="bi bi-file-earmark-pdf me-1"></i> Buka Laporan
                </a>
            </div>
        </div>
    </div>
</div>
@endsection