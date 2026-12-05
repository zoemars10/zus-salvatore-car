@extends('layouts.app')
@section('title', "Data Kendaraan - Zu's Salvatore Car")

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h3 class="font-luxury fw-bold mb-1">Manajemen Armada</h3>
        <p class="text-muted small mb-0">Daftar seluruh kendaraan yang terdaftar di Zu's Salvatore Car.</p>
    </div>
    <a href="{{ route('kendaraan.create') }}" class="btn btn-gold rounded-pill px-4 py-2 shadow-sm">
        <i class="bi bi-plus-lg me-1"></i> Tambah Kendaraan
    </a>
</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-body p-0 table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th class="ps-4 py-3">No</th>
                    <th>Foto</th>
                    <th>Kode</th>
                    <th>Kendaraan</th>
                    <th>Plat Nomor</th>
                    <th>Harga / Hari</th>
                    <th>Status</th>
                    <th class="pe-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kendaraans as $index => $k)
                <tr>
                    <td class="ps-4 fw-semibold text-muted">{{ $index + 1 }}</td>
                    <td>
                        @if($k->gambar)
                            <img src="{{ asset('storage/' . $k->gambar) }}" width="75" height="50" class="rounded-3 object-fit-cover shadow-sm">
                        @else
                            <div class="bg-light border rounded-3 d-flex align-items-center justify-content-center text-muted" style="width: 75px; height: 50px;">
                                <i class="bi bi-image"></i>
                            </div>
                        @endif
                    </td>
                    <td><span class="badge bg-dark text-gold px-2 py-1">{{ $k->kode_kendaraan }}</span></td>
                    <td>
                        <div class="fw-bold">{{ $k->nama_kendaraan }}</div>
                        <small class="text-muted">{{ $k->merk }}</small>
                    </td>
                    <td><span class="badge bg-light text-dark border">{{ $k->plat_nomor }}</span></td>
                    <td class="fw-bold text-dark">Rp {{ number_format($k->harga_sewa, 0, ',', '.') }}</td>
                    <td>
                        <span class="badge rounded-pill px-3 py-2 {{ $k->status == 'tersedia' ? 'bg-success bg-opacity-10 text-success' : 'bg-warning bg-opacity-25 text-dark' }}">
                            <i class="bi {{ $k->status == 'tersedia' ? 'bi-check-circle-fill' : 'bi-key-fill' }} me-1"></i>
                            {{ ucfirst($k->status) }}
                        </span>
                    </td>
                    <td class="pe-4 text-center">
                        <a href="{{ route('kendaraan.edit', $k->id) }}" class="btn btn-sm btn-outline-warning rounded-pill px-3 me-1">
                            <i class="bi bi-pencil-square"></i> Edit
                        </a>
                        <form action="{{ route('kendaraan.destroy', $k->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus kendaraan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                                <i class="bi bi-trash"></i> Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-5 text-muted">
                        <i class="bi bi-car-front fs-1 d-block mb-2"></i>
                        Belum ada data kendaraan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection