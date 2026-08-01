<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $table = 'supplier';

    protected $primaryKey = 'id_supplier';

    public $timestamps = false;

    protected $fillable = ['nama_supplier', 'jenis_pasokan', 'peran'];

    public function bahanUtama()
    {
        return $this->hasMany(BahanBaku::class, 'id_supplier_utama', 'id_supplier');
    }

    public function bahanCadangan()
    {
        return $this->hasMany(BahanBaku::class, 'id_supplier_cadangan', 'id_supplier');
    }
}
