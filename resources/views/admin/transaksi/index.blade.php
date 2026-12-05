@extends('layouts.app')
@section('title', "Data Transaksi - Zu's Salvatore Car")

@section('content')
<div class="mb-4">
    <h3 class="font-luxury fw-bold mb-1">Data Transaksi & Pengembalian</h3>
    <p class="text-muted small mb-0">Kelola pengembalian armada dan kalkulasi denda keterlambatan secara otomatis.</p>
</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-body p-0 table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th class="ps-4 py-3">No</th>
                    <th>Pelanggan</th>
                    <th>Kendaraan</th>
                    <th>Jadwal Sewa</th>
                    <th>Biaya & Denda</th>
                    <th>Status</th>
                    <th class="pe-4">Aksi Pengembalian</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksis as $i => $t)
                <tr>
                    <td class="ps-4 fw-semibold text-muted">{{ $i + 1 }}</td>
                    <td>
                        <div class="fw-bold">{{ $t->user->name }}</div>
                        <small class="text-muted"><i class="bi bi-telephone me-1"></i>{{ $t->user->no_telp }}</small>
                    </td>
                    <td>
                        <div class="fw-bold">{{ $t->kendaraan->nama_kendaraan }}</div>
                        <small class="text-muted">{{ $t->kendaraan->plat_nomor }}</small>
                    </td>
                    <td class="small">
                        <div><span class="text-muted">Sewa:</span> {{ $t->tgl_sewa }}</div>
                        <div><span class="text-muted">Rencana:</span> {{ $t->tgl_kembali_rencana }}</div>
                        @if($t->tgl_kembali_aktual)
                            <div class="text-success fw-semibold">Aktual: {{ $t->tgl_kembali_aktual }}</div>
                        @endif
                    </td>
                    <td class="small">
                        <div class="fw-bold">Sewa: Rp {{ number_format($t->total_harga, 0, ',', '.') }}</div>
                        <div class="{{ $t->denda > 0 ? 'text-danger fw-bold' : 'text-muted' }}">
                            Denda: Rp {{ number_format($t->denda, 0, ',', '.') }}
                        </div>
                    </td>
                    <td>
                        <span class="badge rounded-pill px-3 py-2 {{ $t->status == 'selesai' ? 'bg-success bg-opacity-10 text-success' : 'bg-warning bg-opacity-25 text-dark' }}">
                            <i class="bi {{ $t->status == 'selesai' ? 'bi-check-circle-fill' : 'bi-hourglass-split' }} me-1"></i>
                            {{ ucfirst($t->status) }}
                        </span>
                    </td>
                    <td class="pe-4">
                        @if($t->status == 'disewa')
                        <form action="{{ route('admin.transaksi.kembalikan', $t->id) }}" method="POST" class="d-flex gap-2 align-items-center">
                            @csrf
                            @method('PUT')
                            <input type="date" name="tgl_kembali_aktual" class="form-control form-control-sm" value="{{ date('Y-m-d') }}" required>
                            <button type="submit" class="btn btn-gold btn-sm rounded-pill px-3 text-nowrap">
                                <i class="bi bi-check2"></i> Kembalikan
                            </button>
                        </form>
                        @else
                            <span class="text-muted small"><i class="bi bi-check-all text-success"></i> Selesai</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5 text-muted">
                        <i class="bi bi-receipt fs-1 d-block mb-2"></i>
                        Belum ada data transaksi.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection