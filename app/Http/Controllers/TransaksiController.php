<?php

namespace App\Http\Controllers;

use App\Models\Kendaraan;
use App\Models\Transaksi;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransaksiController extends Controller
{
    // === FITUR PELANGGAN ===

    // Menampilkan katalog kendaraan yang tersedia
    public function katalog()
    {
        $kendaraans = Kendaraan::where('status', 'tersedia')->latest()->get();
        return view('pelanggan.dashboard', compact('kendaraans'));
    }

    // Proses pemesanan kendaraan oleh pelanggan
    public function sewa(Request $request, Kendaraan $kendaraan)
    {
        if ($kendaraan->status !== 'tersedia') {
            return back()->with('error', 'Maaf, kendaraan ini sedang disewa.');
        }

        $request->validate([
            'tgl_sewa' => 'required|date|after_or_equal:today',
            'tgl_kembali_rencana' => 'required|date|after:tgl_sewa',
        ]);

        $tglSewa = Carbon::parse($request->tgl_sewa);
        $tglKembali = Carbon::parse($request->tgl_kembali_rencana);
        $lamaSewa = (int) $tglSewa->diffInDays($tglKembali);
        $totalHarga = $lamaSewa * $kendaraan->harga_sewa;

        Transaksi::create([
            'user_id' => Auth::id(),
            'kendaraan_id' => $kendaraan->id,
            'tgl_sewa' => $request->tgl_sewa,
            'tgl_kembali_rencana' => $request->tgl_kembali_rencana,
            'total_harga' => $totalHarga,
            'denda' => 0,
            'status' => 'disewa',
        ]);

        // Ubah status kendaraan jadi disewa
        $kendaraan->update(['status' => 'disewa']);

        return redirect()->route('pelanggan.riwayat')
            ->with('success', 'Berhasil menyewa ' . $kendaraan->nama_kendaraan . ' selama ' . $lamaSewa . ' hari!');
    }

    // Riwayat sewa milik pelanggan yang sedang login
    public function riwayatPelanggan()
    {
        $transaksis = Transaksi::with('kendaraan')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('pelanggan.riwayat', compact('transaksis'));
    }

    // === FITUR ADMIN ===

    // Menampilkan semua data transaksi untuk Admin
    public function indexAdmin()
    {
        $transaksis = Transaksi::with(['user', 'kendaraan'])->latest()->get();
        return view('admin.transaksi.index', compact('transaksis'));
    }

    // Proses pengembalian kendaraan & hitung denda bertingkat otomatis
    public function kembalikan(Request $request, Transaksi $transaksi)
    {
        $request->validate([
            'tgl_kembali_aktual' => 'required|date|after_or_equal:' . $transaksi->tgl_sewa,
        ]);

        $tglRencana = Carbon::parse($transaksi->tgl_kembali_rencana);
        $tglAktual = Carbon::parse($request->tgl_kembali_aktual);

        $denda = 0;
        if ($tglAktual->greaterThan($tglRencana)) {
            $hariTerlambat = (int) $tglRencana->diffInDays($tglAktual);
            $hargaSewa = $transaksi->kendaraan->harga_sewa;

            // Penentuan tarif denda per hari berdasarkan harga sewa kendaraan
            if ($hargaSewa < 500000) {
                $tarifDenda = 100000;
            } elseif ($hargaSewa < 5000000) {
                $tarifDenda = 500000;
            } elseif ($hargaSewa > 10000000) {
                $tarifDenda = 4000000;
            } else {
                // Rentang Rp 5.000.000 s/d Rp 10.000.000
                $tarifDenda = 1000000;
            }

            $denda = $hariTerlambat * $tarifDenda;
        }

        $transaksi->update([
            'tgl_kembali_aktual' => $request->tgl_kembali_aktual,
            'denda' => $denda,
            'status' => 'selesai',
        ]);

        // Kembalikan status kendaraan jadi tersedia lagi
        $transaksi->kendaraan->update(['status' => 'tersedia']);

        $pesan = $denda > 0
            ? 'Kendaraan dikembalikan dengan denda keterlambatan Rp ' . number_format($denda, 0, ',', '.')
            : 'Kendaraan berhasil dikembalikan tepat waktu (Tanpa Denda).';

        return back()->with('success', $pesan);
    }
}