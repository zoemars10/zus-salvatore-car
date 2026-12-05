<?php

namespace App\Http\Controllers;

use App\Models\Kendaraan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KendaraanController extends Controller
{
    public function index()
    {
        $kendaraans = Kendaraan::latest()->get();
        return view('admin.kendaraan.index', compact('kendaraans'));
    }

    public function create()
    {
        return view('admin.kendaraan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_kendaraan' => 'required|max:20|unique:kendaraans,kode_kendaraan',
            'nama_kendaraan' => 'required|max:100',
            'merk'           => 'required|max:50',
            'plat_nomor'     => 'required|max:20|unique:kendaraans,plat_nomor',
            'harga_sewa'     => 'required|integer|min:1000',
            'gambar'         => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('kendaraan', 'public');
        }

        Kendaraan::create($data);

        return redirect()->route('kendaraan.index')->with('success', 'Data kendaraan berhasil ditambahkan!');
    }

    public function edit(Kendaraan $kendaraan)
    {
        return view('admin.kendaraan.edit', compact('kendaraan'));
    }

    public function update(Request $request, Kendaraan $kendaraan)
    {
        $request->validate([
            'kode_kendaraan' => 'required|max:20|unique:kendaraans,kode_kendaraan,' . $kendaraan->id,
            'nama_kendaraan' => 'required|max:100',
            'merk'           => 'required|max:50',
            'plat_nomor'     => 'required|max:20|unique:kendaraans,plat_nomor,' . $kendaraan->id,
            'harga_sewa'     => 'required|integer|min:1000',
            'status'         => 'required|in:tersedia,disewa',
            'gambar'         => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('gambar')) {
            if ($kendaraan->gambar) {
                Storage::disk('public')->delete($kendaraan->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('kendaraan', 'public');
        }

        $kendaraan->update($data);

        return redirect()->route('kendaraan.index')->with('success', 'Data kendaraan berhasil diperbarui!');
    }

    public function destroy(Kendaraan $kendaraan)
    {
        if ($kendaraan->gambar) {
            Storage::disk('public')->delete($kendaraan->gambar);
        }
        $kendaraan->delete();

        return redirect()->route('kendaraan.index')->with('success', 'Data kendaraan berhasil dihapus!');
    }
}