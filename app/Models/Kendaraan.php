<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kendaraan extends Model
{
    protected $fillable = [
        'kode_kendaraan', 'nama_kendaraan', 'merk',
        'plat_nomor', 'harga_sewa', 'status', 'gambar'
    ];

    public function transaksis()
    {
        return $this->hasMany(Transaksi::class);
    }
}