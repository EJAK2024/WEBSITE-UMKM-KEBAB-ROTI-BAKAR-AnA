<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class MenuBahanBaku extends Pivot
{
    protected $table = 'menu_bahan_baku';

    public $timestamps = false;

    protected $fillable = ['id_menu', 'id_bahan', 'takaran', 'qty_per_menu'];
}
