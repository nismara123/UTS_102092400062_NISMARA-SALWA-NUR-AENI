<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';

    protected $fillable = [
        'pengadaan_stok_id',
        'kode_pembayaran',
        'metode_pembayaran',
        'jumlah_bayar',
        'status_pembayaran',
        'transaction_id',
        'snap_token',
        'tanggal_bayar'
    ];

    public function pengadaan()
{
    return $this->belongsTo(
        Pengadaan::class,
        'pengadaan_stok_id'
    );
}
}
