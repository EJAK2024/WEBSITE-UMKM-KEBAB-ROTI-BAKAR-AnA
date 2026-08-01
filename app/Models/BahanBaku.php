<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BahanBaku extends Model
{
    protected $table = 'bahan_baku';

    protected $primaryKey = 'id_bahan';

    public $timestamps = false;

    protected $fillable = ['nama_bahan', 'satuan', 'id_supplier_utama', 'id_supplier_cadangan'];

    public function supplierUtama()
    {
        return $this->belongsTo(Supplier::class, 'id_supplier_utama', 'id_supplier');
    }

    public function supplierCadangan()
    {
        return $this->belongsTo(Supplier::class, 'id_supplier_cadangan', 'id_supplier');
    }

    public function menus()
    {
        return $this->belongsToMany(Menu::class, 'menu_bahan_baku', 'id_bahan', 'id_menu')
            ->withPivot('takaran');
    }
}
