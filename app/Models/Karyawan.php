<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Karyawan extends Authenticatable
{
    use Notifiable;

    protected $table = 'karyawan';

    protected $primaryKey = 'id_karyawan';

    public $timestamps = false;

    protected $fillable = [
        'nama_karyawan',
        'username',
        'password',
        'no_telepon',
    ];

    protected $hidden = ['password'];

    public function getAuthIdentifierName()
    {
        return 'id_karyawan';
    }

    public function getAuthPassword()
    {
        return $this->password;
    }

    public function jabatan()
    {
        return $this->belongsToMany(Jabatan::class, 'karyawan_jabatan', 'id_karyawan', 'id_jabatan');
    }

    public function pesanan()
    {
        return $this->hasMany(Pesanan::class, 'id_karyawan', 'id_karyawan');
    }

    public function getDaftarJabatanAttribute()
    {
        return $this->jabatan->pluck('nama_jabatan')->join(', ');
    }

    public function isOwner(): bool
    {
        return $this->jabatan->contains('nama_jabatan', 'Owner');
    }
}
