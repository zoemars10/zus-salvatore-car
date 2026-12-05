<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', "Zu's Salvatore Car")</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f4f6f9;
        }
        .font-luxury {
            font-family: 'Playfair Display', serif;
        }
        .navbar-luxury {
            background: linear-gradient(90deg, #0b0f19 0%, #161e2e 100%);
            border-bottom: 2px solid #d4af37;
        }
        .text-gold {
            color: #d4af37 !important;
        }
        .btn-gold {
            background: linear-gradient(135deg, #d4af37 0%, #b58d1e 100%);
            color: #0b0f19;
            font-weight: 600;
            border: none;
            transition: all 0.2s ease;
        }
        .btn-gold:hover {
            background: linear-gradient(135deg, #e5c158 0%, #c79c24 100%);
            color: #0b0f19;
            transform: translateY(-1px);
        }
        .nav-link.active-gold {
            color: #d4af37 !important;
            font-weight: 600;
        }
    </style>
    @stack('styles')
</head>
<body>
    @auth
    <nav class="navbar navbar-expand-lg navbar-dark navbar-luxury shadow-sm mb-4 py-3">
        <div class="container">
            <a class="navbar-brand fw-bold font-luxury text-gold fs-4" href="#">
                <i class="bi bi-car-front-fill me-2"></i>Zu's Salvatore Car
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav me-auto ms-lg-4 gap-lg-2">
                    @if(Auth::user()->role === 'admin')
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active-gold' : '' }}" href="{{ route('admin.dashboard') }}">
                                <i class="bi bi-speedometer2 me-1"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('kendaraan.*') ? 'active-gold' : '' }}" href="{{ route('kendaraan.index') }}">
                                <i class="bi bi-car-front me-1"></i> Data Kendaraan
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.transaksi.*') ? 'active-gold' : '' }}" href="{{ route('admin.transaksi.index') }}">
                                <i class="bi bi-receipt-cutoff me-1"></i> Data Transaksi
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.laporan.*') ? 'active-gold' : '' }}" href="{{ route('admin.laporan.index') }}">
                                <i class="bi bi-file-earmark-pdf me-1"></i> Laporan
                            </a>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('pelanggan.dashboard') ? 'active-gold' : '' }}" href="{{ route('pelanggan.dashboard') }}">
                                <i class="bi bi-grid me-1"></i> Katalog Armada
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('pelanggan.riwayat') ? 'active-gold' : '' }}" href="{{ route('pelanggan.riwayat') }}">
                                <i class="bi bi-clock-history me-1"></i> Riwayat Sewa
                            </a>
                        </li>
                    @endif
                </ul>
                <div class="d-flex align-items-center text-white gap-3 mt-3 mt-lg-0">
                    <div class="text-end d-none d-lg-block">
                        <div class="small fw-semibold lh-1">{{ Auth::user()->name }}</div>
                        <span class="badge bg-warning bg-opacity-25 text-gold" style="font-size: 0.7rem;">
                            {{ strtoupper(Auth::user()->role) }}
                        </span>
                    </div>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                            <i class="bi bi-box-arrow-right me-1"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <div class="container pb-5">
        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm d-flex align-items-center">
                <i class="bi bi-check-circle-fill me-2 fs-5"></i> {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger border-0 shadow-sm d-flex align-items-center">
                <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i> {{ session('error') }}
            </div>
        @endif
        @yield('content')
    </div>
    @else
        @yield('content')
    @endauth

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>