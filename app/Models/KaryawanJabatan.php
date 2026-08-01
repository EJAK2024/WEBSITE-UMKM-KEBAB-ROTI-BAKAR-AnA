<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class KaryawanJabatan extends Pivot
{
    protected $table = 'karyawan_jabatan';

    public $timestamps = false;

    protected $fillable = ['id_karyawan', 'id_jabatan'];
}
