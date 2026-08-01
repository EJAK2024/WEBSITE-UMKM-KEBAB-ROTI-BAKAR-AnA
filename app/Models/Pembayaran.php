<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';

    protected $primaryKey = 'id_pembayaran';

    public $timestamps = false;

    protected $fillable = [
        'id_pesanan',
        'metode_pembayaran',
        'biaya_ongkir',
        'total_bayar',
        'tanggal_bayar',
    ];

    protected $casts = [
        'biaya_ongkir' => 'decimal:2',
        'total_bayar' => 'decimal:2',
        'tanggal_bayar' => 'datetime',
    ];

    const METODE_PEMBAYARAN = ['Tunai', 'E-wallet', 'Transfer'];

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class, 'id_pesanan', 'id_pesanan');
    }
}
