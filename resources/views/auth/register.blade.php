@extends('layouts.app')
@section('title', "Daftar Akun - Zu's Salvatore Car")

@push('styles')
<style>
    .auth-wrapper {
        min-height: 100vh;
    }
    .register-panel {
        background: linear-gradient(145deg, #0b0f19 0%, #0f2922 65%, #1c1917 100%);
        position: relative;
        overflow: hidden;
    }
    .register-panel::before {
        content: "";
        position: absolute;
        width: 400px;
        height: 400px;
        background: radial-gradient(circle, rgba(16, 185, 129, 0.2) 0%, transparent 70%);
        top: -80px;
        left: -80px;
    }
    .text-gold {
        color: #d4af37 !important;
    }
    .btn-emerald {
        background: linear-gradient(135deg, #059669 0%, #047857 100%);
        color: #ffffff;
        font-weight: 600;
        border: none;
        transition: all 0.25s ease;
    }
    .btn-emerald:hover {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: #ffffff;
        transform: translateY(-1px);
        box-shadow: 0 6px 18px rgba(16, 185, 129, 0.35);
    }
    .form-control:focus {
        border-color: #10b981;
        box-shadow: 0 0 0 0.2rem rgba(16, 185, 129, 0.2);
    }
</style>
@endpush

@section('content')
<div class="container-fluid p-0">
    <div class="row g-0 auth-wrapper">
        {{-- Panel Kiri: Form Register --}}
        <div class="col-lg-7 d-flex align-items-center justify-content-center bg-white p-4 p-md-5">
            <div class="w-100" style="max-width: 540px;">
                <div class="d-lg-none text-center mb-4">
                    <h2 class="font-luxury fw-bold mb-0">Zu's <span class="text-gold">Salvatore</span> Car</h2>
                </div>

                <div class="mb-4">
                    <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill mb-2">
                        <i class="bi bi-person-plus-fill me-1"></i> Registrasi Pelanggan Baru
                    </span>
                    <h3 class="fw-bold text-dark mb-1">Buat Akun Anda</h3>
                    <p class="text-muted small">Lengkapi data diri berikut untuk mulai menyewa kendaraan di Zu's Salvatore Car.</p>
                </div>

                @if($errors->any())
                    <div class="alert alert-danger py-2 small">
                        <ul class="mb-0 ps-3">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('register.post') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-secondary">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control py-2" placeholder="Nama lengkap Anda" value="{{ old('name') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-secondary">No. Telepon / WA</label>
                            <input type="text" name="no_telp" class="form-control py-2" placeholder="08xxxxxxxxxx" value="{{ old('no_telp') }}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold text-secondary">Alamat Email</label>
                            <input type="email" name="email" class="form-control py-2" placeholder="nama@email.com" value="{{ old('email') }}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold text-secondary">Alamat Lengkap</label>
                            <textarea name="alamat" class="form-control" rows="2" placeholder="Masukkan alamat domisili saat ini" required>{{ old('alamat') }}</textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-secondary">Password</label>
                            <input type="password" name="password" class="form-control py-2" placeholder="Min. 6 karakter" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-secondary">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" class="form-control py-2" placeholder="Ulangi password" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-emerald w-100 py-2 rounded-3 mt-4">
                        Daftar Sekarang <i class="bi bi-check2-circle ms-1"></i>
                    </button>
                </form>

                <div class="text-center mt-4">
                    <span class="text-muted small">Sudah memiliki akun?</span>
                    <a href="{{ route('login') }}" class="text-decoration-none fw-bold text-success ms-1">Login di sini</a>
                </div>
            </div>
        </div>

        {{-- Panel Kanan: Branding --}}
        <div class="col-lg-5 d-none d-lg-flex flex-column justify-content-between p-5 text-white register-panel">
            <div class="position-relative z-1">
                <h4 class="font-luxury fw-bold mb-0">Zu's <span class="text-gold">Salvatore</span> Car</h4>
            </div>

            <div class="position-relative z-1 my-auto">
                <h2 class="fw-bold mb-3">Mulai Perjalanan Terbaik Anda Hari Ini.</h2>
                <p class="text-white-50 mb-4">
                    Dengan satu akun, Anda dapat memantau ketersediaan armada, memesan kendaraan secara online, dan melihat riwayat transaksi kapan saja.
                </p>
                <ul class="list-unstyled text-white-50 small d-grid gap-2">
                    <li><i class="bi bi-check-circle-fill text-success me-2"></i> Tanpa biaya pendaftaran</li>
                    <li><i class="bi bi-check-circle-fill text-success me-2"></i> Pilihan kendaraan beragam & terawat</li>
                    <li><i class="bi bi-check-circle-fill text-success me-2"></i> Transparansi harga sewa & pengembalian</li>
                    <li><i class="bi bi-check-circle-fill text-success me-2"></i> Terbaik se ASIA TENGGARA</li>
                </ul>
            </div>

            <div class="position-relative z-1 text-white-50 small">
                &copy; {{ date('Y') }} Zu's Salvatore Car
            </div>
        </div>
    </div>
</div>
@endsection