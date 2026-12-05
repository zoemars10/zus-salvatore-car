@extends('layouts.app')
@section('title', "Laporan Transaksi - Zu's Salvatore Car")

@section('content')
<div class="mb-4">
    <h3 class="font-luxury fw-bold mb-1">Laporan Transaksi & Pendapatan</h3>
    <p class="text-muted small mb-0">Filter berdasarkan periode tanggal sewa dan ekspor ke format PDF.</p>
</div>

<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-4">
        <form action="{{ route('admin.laporan.index') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-semibold text-secondary">Tanggal Awal</label>
                <input type="date" name="tgl_awal" class="form-control" value="{{ request('tgl_awal') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold text-secondary">Tanggal Akhir</label>
                <input type="date" name="tgl_akhir" class="form-control" value="{{ request('tgl_akhir') }}">
            </div>
            <div class="col-md-6 d-flex flex-wrap gap-2">
                <button type="submit" class="btn btn-dark rounded-pill px-4">
                    <i class="bi bi-funnel me-1"></i> Filter
                </button>
                <a href="{{ route('admin.laporan.index') }}" class="btn btn-light border rounded-pill px-4">
                    Reset
                </a>
                <a href="{{ route('admin.laporan.pdf', request()->query()) }}" target="_blank" class="btn btn-danger rounded-pill px-4 ms-md-auto">
                    <i class="bi bi-file-earmark-pdf-fill me-1"></i> Cetak PDF
                </a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-body p-0 table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th class="ps-4 py-3">No</th>
                    <th>Pelanggan</th>
                    <th>Kendaraan</th>
                    <th>Tgl Sewa</th>
                    <th>Kembali Aktual</th>
                    <th>Status</th>
                    <th>Biaya Sewa</th>
                    <th class="pe-4">Denda</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksis as $i => $t)
                <tr>
                    <td class="ps-4 text-muted fw-semibold">{{ $i + 1 }}</td>
                    <td class="fw-bold">{{ $t->user->name }}</td>
                    <td>
                        <div>{{ $t->kendaraan->nama_kendaraan }}</div>
                        <small class="text-muted">{{ $t->kendaraan->plat_nomor }}</small>
                    </td>
                    <td class="small">{{ $t->tgl_sewa }}</td>
                    <td class="small">{{ $t->tgl_kembali_aktual ?? '-' }}</td>
                    <td>
                        <span class="badge rounded-pill px-3 py-1 {{ $t->status == 'selesai' ? 'bg-success bg-opacity-10 text-success' : 'bg-warning bg-opacity-25 text-dark' }}">
                            {{ ucfirst($t->status) }}
                        </span>
                    </td>
                    <td class="fw-semibold">Rp {{ number_format($t->total_harga, 0, ',', '.') }}</td>
                    <td class="pe-4 {{ $t->denda > 0 ? 'text-danger fw-bold' : 'text-muted' }}">
                        Rp {{ number_format($t->denda, 0, ',', '.') }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-5 text-muted">
                        <i class="bi bi-file-earmark-x fs-1 d-block mb-2"></i>
                        Tidak ada data transaksi pada periode ini.
                    </td>
                </tr>
                @endforelse
            </tbody>
            <tfoot class="table-light fw-bold">
                <tr>
                    <td colspan="6" class="text-end py-3">Subtotal</td>
                    <td>Rp {{ number_format($totalSewa, 0, ',', '.') }}</td>
                    <td class="pe-4 text-danger">Rp {{ number_format($totalDenda, 0, ',', '.') }}</td>
                </tr>
                <tr class="table-dark">
                    <td colspan="6" class="text-end py-3 text-gold">TOTAL PENDAPATAN KESELURUHAN</td>
                    <td colspan="2" class="pe-4 text-gold fs-6">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection