<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Zu's Salvatore Car</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #222; }
        .header { text-align: center; border-bottom: 2px solid #0b0f19; padding-bottom: 10px; margin-bottom: 15px; }
        .header h2 { margin: 0; letter-spacing: 1px; color: #0b0f19; }
        .header p { margin: 4px 0 0; font-size: 11px; color: #555; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #333; padding: 6px 8px; text-align: left; }
        th { background-color: #0b0f19; color: #d4af37; }
        .text-right { text-align: right; }
        .fw-bold { font-weight: bold; }
        .total-row { background-color: #f4f4f4; }
    </style>
</head>
<body>
    <div class="header">
        <h2>ZU'S SALVATORE CAR</h2>
        <p>LAPORAN TRANSAKSI RENTAL KENDARAAN</p>
        <p>Periode: {{ $tglAwal && $tglAkhir ? $tglAwal . ' s/d ' . $tglAkhir : 'Semua Periode' }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Pelanggan</th>
                <th>Kendaraan</th>
                <th>Tgl Sewa</th>
                <th>Rencana Kembali</th>
                <th>Aktual Kembali</th>
                <th>Status</th>
                <th class="text-right">Biaya Sewa</th>
                <th class="text-right">Denda</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transaksis as $i => $t)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $t->user->name }}</td>
                <td>{{ $t->kendaraan->nama_kendaraan }} ({{ $t->kendaraan->plat_nomor }})</td>
                <td>{{ $t->tgl_sewa }}</td>
                <td>{{ $t->tgl_kembali_rencana }}</td>
                <td>{{ $t->tgl_kembali_aktual ?? '-' }}</td>
                <td>{{ ucfirst($t->status) }}</td>
                <td class="text-right">Rp {{ number_format($t->total_harga, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($t->denda, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="fw-bold">
                <td colspan="7" class="text-right">Subtotal</td>
                <td class="text-right">Rp {{ number_format($totalSewa, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($totalDenda, 0, ',', '.') }}</td>
            </tr>
            <tr class="fw-bold total-row">
                <td colspan="7" class="text-right">TOTAL PENDAPATAN KESELURUHAN</td>
                <td colspan="2" class="text-right">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>
</body>
</html>