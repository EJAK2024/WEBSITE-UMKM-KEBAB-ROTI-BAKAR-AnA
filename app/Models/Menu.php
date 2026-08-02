<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $table = 'menu';

    protected $primaryKey = 'id_menu';

    public $timestamps = false;

    protected $fillable = ['nama_menu', 'id_kategori', 'harga', 'harga_modal', 'status'];

    protected $casts = [
        'harga' => 'decimal:2',
        'harga_modal' => 'decimal:2',
    ];

    public function kategori()
    {
        return $this->belongsTo(KategoriMenu::class, 'id_kategori', 'id_kategori');
    }

    public function bahanBaku()
    {
        return $this->belongsToMany(BahanBaku::class, 'menu_bahan_baku', 'id_menu', 'id_bahan')
            ->withPivot('takaran', 'qty_per_menu');
    }

    public function detail()
    {
        return $this->hasMany(DetailPesanan::class, 'id_menu', 'id_menu');
    }
}
