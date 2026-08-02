<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $table = 'pesanan';

    protected $primaryKey = 'id_pesanan';

    public $timestamps = false;

    public $incrementing = true;

    protected $fillable = [
        'tanggal_pesanan',
        'id_pelanggan',
        'id_karyawan',
        'jenis_pesanan',
        'jarak_meter',
        'status_pesanan',
    ];

    protected $casts = [
        'tanggal_pesanan' => 'datetime',
        'jarak_meter' => 'integer',
    ];

    const JENIS_PESANAN = ['Dine-in', 'Take Away', 'Delivery'];

    const STATUS_PESANAN = ['Diproses', 'Selesai', 'Diantar', 'Dibatalkan'];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan', 'id_pelanggan');
    }

    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class, 'id_karyawan', 'id_karyawan');
    }

    public function detail()
    {
        return $this->hasMany(DetailPesanan::class, 'id_pesanan', 'id_pesanan');
    }

    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class, 'id_pesanan', 'id_pesanan');
    }

    public function getTotalItemAttribute()
    {
        return $this->detail()->sum('jumlah');
    }
}
