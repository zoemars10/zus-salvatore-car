@extends('layouts.app')
@section('title', "Login - Zu's Salvatore Car")

@push('styles')
<style>
    .auth-wrapper {
        min-height: 100vh;
    }
    .brand-panel {
        background: linear-gradient(135deg, #0b0f19 0%, #1a2235 60%, #2c1e12 100%);
        position: relative;
        overflow: hidden;
    }
    .brand-panel::before {
        content: "";
        position: absolute;
        width: 420px;
        height: 420px;
        background: radial-gradient(circle, rgba(212, 175, 55, 0.22) 0%, transparent 70%);
        top: -100px;
        right: -100px;
    }
    .brand-panel::after {
        content: "";
        position: absolute;
        width: 350px;
        height: 350px;
        background: radial-gradient(circle, rgba(212, 175, 55, 0.12) 0%, transparent 70%);
        bottom: -80px;
        left: -80px;
    }
    .text-gold {
        color: #d4af37 !important;
    }
    .btn-gold {
        background: linear-gradient(135deg, #d4af37 0%, #b58d1e 100%);
        color: #0b0f19;
        font-weight: 700;
        border: none;
        transition: all 0.25s ease;
    }
    .btn-gold:hover {
        background: linear-gradient(135deg, #e5c158 0%, #c79c24 100%);
        color: #0b0f19;
        transform: translateY(-1px);
        box-shadow: 0 6px 18px rgba(212, 175, 55, 0.35);
    }
    .form-control:focus {
        border-color: #d4af37;
        box-shadow: 0 0 0 0.2rem rgba(212, 175, 55, 0.2);
    }
    .feature-badge {
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid rgba(212, 175, 55, 0.25);
        backdrop-filter: blur(6px);
    }
</style>
@endpush

@section('content')
<div class="container-fluid p-0">
    <div class="row g-0 auth-wrapper">
        {{-- Panel Kiri: Branding --}}
        <div class="col-lg-6 d-none d-lg-flex flex-column justify-content-between p-5 text-white brand-panel">
            <div class="position-relative z-1">
                <span class="badge rounded-pill px-3 py-2 text-gold border border-warning border-opacity-50 bg-dark bg-opacity-50">
                    <i class="bi bi-car-front-fill me-1"></i> PREMIUM CAR RENTAL
                </span>
            </div>

            <div class="position-relative z-1 my-auto">
                <h1 class="display-4 fw-bold font-luxury mb-3">
                    Zu's <span class="text-gold">Salvatore</span> Car
                </h1>
                <p class="lead text-white-50 mb-4" style="max-width: 460px;">
                    Nikmati pengalaman berkendara kelas atas dengan armada terawat, proses reservasi instan, dan layanan transparan.
                </p>

                <div class="row g-3 mt-2" style="max-width: 480px;">
                    <div class="col-6">
                        <div class="p-3 rounded-3 feature-badge">
                            <i class="bi bi-shield-check text-gold fs-4"></i>
                            <div class="fw-semibold mt-1">Armada Prima</div>
                            <small class="text-white-50">Servis rutin & siap jalan</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 rounded-3 feature-badge">
                            <i class="bi bi-lightning-charge text-gold fs-4"></i>
                            <div class="fw-semibold mt-1">Booking Cepat</div>
                            <small class="text-white-50">Konfirmasi real-time</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="position-relative z-1 text-white-50 small">
                &copy; {{ date('Y') }} Zu's Salvatore Car. All rights reserved.
            </div>
        </div>

        {{-- Panel Kanan: Form Login --}}
        <div class="col-lg-6 d-flex align-items-center justify-content-center bg-white p-4 p-md-5">
            <div class="w-100" style="max-width: 410px;">
                {{-- Logo khusus tampilan HP --}}
                <div class="d-lg-none text-center mb-4">
                    <h2 class="font-luxury fw-bold mb-0">Zu's <span class="text-gold">Salvatore</span> Car</h2>
                    <small class="text-muted">Premium Car Rental</small>
                </div>

                <div class="mb-4">
                    <h3 class="fw-bold text-dark mb-1">Selamat Datang</h3>
                    <p class="text-muted small">Masuk ke akun Anda untuk melanjutkan pemesanan atau mengelola armada.</p>
                </div>

                @if(session('success'))
                    <div class="alert alert-success d-flex align-items-center py-2 small">
                        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger d-flex align-items-center py-2 small">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('login.post') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Alamat Email</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted">
                                <i class="bi bi-envelope"></i>
                            </span>
                            <input type="email" name="email" class="form-control border-start-0 ps-0 py-2" placeholder="nama@email.com" value="{{ old('email') }}" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-semibold text-secondary">Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted">
                                <i class="bi bi-lock"></i>
                            </span>
                            <input type="password" id="loginPassword" name="password" class="form-control border-start-0 border-end-0 ps-0 py-2" placeholder="Masukkan password" required>
                            <button class="btn btn-light border border-start-0 text-muted" type="button" onclick="togglePass('loginPassword', this)">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-gold w-100 py-2 rounded-3 mb-3">
                        Masuk Sekarang <i class="bi bi-arrow-right ms-1"></i>
                    </button>
                </form>

                <div class="text-center mt-4">
                    <span class="text-muted small">Belum punya akun pelanggan?</span>
                    <a href="{{ route('register') }}" class="text-decoration-none fw-bold text-dark ms-1">Daftar di sini</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function togglePass(id, btn) {
        const input = document.getElementById(id);
        const icon = btn.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('bi-eye', 'bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('bi-eye-slash', 'bi-eye');
        }
    }
</script>
@endpush