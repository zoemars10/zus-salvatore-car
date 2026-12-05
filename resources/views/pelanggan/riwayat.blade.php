@extends('layouts.app')
@section('title', "Riwayat Sewa - Zu's Salvatore Car")

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="font-luxury fw-bold mb-1">Riwayat Penyewaan Saya</h3>
        <p class="text-muted small mb-0">Pantau status pemesanan dan detail pengembalian armada Anda.</p>
    </div>
    <a href="{{ route('pelanggan.dashboard') }}" class="btn btn-gold btn-sm rounded-pill px-3 py-2">
        <i class="bi bi-plus-circle me-1"></i> Sewa Lagi
    </a>
</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-body p-0 table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th class="ps-4 py-3">No</th>
                    <th>Kendaraan</th>
                    <th>Jadwal Sewa</th>
                    <th>Kembali Aktual</th>
                    <th>Total Biaya</th>
                    <th>Denda</th>
                    <th class="pe-4 text-center">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksis as $i => $t)
                <tr>
                    <td class="ps-4 fw-semibold text-muted">{{ $i + 1 }}</td>
                    <td>
                        <div class="fw-bold">{{ $t->kendaraan->nama_kendaraan }}</div>
                        <small class="text-muted"><i class="bi bi-upc-scan me-1"></i>{{ $t->kendaraan->plat_nomor }}</small>
                    </td>
                    <td>
                        <div class="small"><i class="bi bi-calendar-event text-primary me-1"></i> {{ $t->tgl_sewa }}</div>
                        <div class="small text-muted"><i class="bi bi-calendar-check text-success me-1"></i> {{ $t->tgl_kembali_rencana }}</div>
                    </td>
                    <td>
                        @if($t->tgl_kembali_aktual)
                            <span class="small fw-semibold text-dark">{{ $t->tgl_kembali_aktual }}</span>
                        @else
                            <span class="text-muted small">-</span>
                        @endif
                    </td>
                    <td class="fw-bold">Rp {{ number_format($t->total_harga, 0, ',', '.') }}</td>
                    <td>
                        @if($t->denda > 0)
                            <span class="text-danger fw-bold">Rp {{ number_format($t->denda, 0, ',', '.') }}</span>
                        @else
                            <span class="text-muted small">Rp 0</span>
                        @endif
                    </td>
                    <td class="pe-4 text-center">
                        <span class="badge rounded-pill px-3 py-2 {{ $t->status == 'selesai' ? 'bg-success bg-opacity-10 text-success' : 'bg-warning bg-opacity-25 text-dark' }}">
                            <i class="bi {{ $t->status == 'selesai' ? 'bi-check-circle-fill' : 'bi-hourglass-split' }} me-1"></i>
                            {{ ucfirst($t->status) }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5 text-muted">
                        <i class="bi bi-receipt fs-1 d-block mb-2"></i>
                        Belum ada riwayat penyewaan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection