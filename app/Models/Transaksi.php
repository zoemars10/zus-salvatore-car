<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $fillable = [
        'user_id', 'kendaraan_id', 'tgl_sewa',
        'tgl_kembali_rencana', 'tgl_kembali_aktual',
        'total_harga', 'denda', 'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function kendaraan()
    {
        return $this->belongsTo(Kendaraan::class);
    }
}