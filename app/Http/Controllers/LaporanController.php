<?php

namespace App\Http\Controllers;

use App\Models\Kendaraan;
use App\Models\Transaksi;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function dashboardAdmin()
    {
        $totalKendaraan    = Kendaraan::count();
        $kendaraanTersedia = Kendaraan::where('status', 'tersedia')->count();
        $sedangDisewa      = Transaksi::where('status', 'disewa')->count();
        $totalPendapatan   = Transaksi::where('status', 'selesai')->sum('total_harga')
                           + Transaksi::where('status', 'selesai')->sum('denda');

        return view('admin.dashboard', compact(
            'totalKendaraan',
            'kendaraanTersedia',
            'sedangDisewa',
            'totalPendapatan'
        ));
    }

    public function index(Request $request)
    {
        $query = Transaksi::with(['user', 'kendaraan'])->latest();

        if ($request->filled('tgl_awal') && $request->filled('tgl_akhir')) {
            $query->whereBetween('tgl_sewa', [$request->tgl_awal, $request->tgl_akhir]);
        }

        $transaksis      = $query->get();
        $totalSewa       = $transaksis->sum('total_harga');
        $totalDenda      = $transaksis->sum('denda');
        $totalPendapatan = $totalSewa + $totalDenda;

        return view('admin.laporan.index', compact(
            'transaksis',
            'totalSewa',
            'totalDenda',
            'totalPendapatan'
        ));
    }

    public function cetakPdf(Request $request)
    {
        $query = Transaksi::with(['user', 'kendaraan'])->latest();

        if ($request->filled('tgl_awal') && $request->filled('tgl_akhir')) {
            $query->whereBetween('tgl_sewa', [$request->tgl_awal, $request->tgl_akhir]);
        }

        $transaksis      = $query->get();
        $totalSewa       = $transaksis->sum('total_harga');
        $totalDenda      = $transaksis->sum('denda');
        $totalPendapatan = $totalSewa + $totalDenda;
        $tglAwal         = $request->tgl_awal;
        $tglAkhir        = $request->tgl_akhir;

        $pdf = Pdf::loadView('admin.laporan.pdf', compact(
            'transaksis',
            'totalSewa',
            'totalDenda',
            'totalPendapatan',
            'tglAwal',
            'tglAkhir'
        ))->setPaper('a4', 'landscape');

        return $pdf->stream('laporan-zus-salvatore-car.pdf');
    }
}