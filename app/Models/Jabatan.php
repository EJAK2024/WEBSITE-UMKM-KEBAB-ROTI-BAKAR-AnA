<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jabatan extends Model
{
    protected $table = 'jabatan';

    protected $primaryKey = 'id_jabatan';

    public $timestamps = false;

    protected $fillable = ['nama_jabatan'];

    public function karyawan()
    {
        return $this->belongsToMany(Karyawan::class, 'karyawan_jabatan', 'id_jabatan', 'id_karyawan');
    }
}
