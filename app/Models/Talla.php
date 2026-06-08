<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Talla extends Model
{
    protected $table = 'tallas';

    protected $fillable = [
        'nombre',
    ];

    /*
    |----------------------------------------
    | RELACIÓN: TALLA ↔ CAMISETAS (M:N)
    |----------------------------------------
    */
    public function camisetas()
    {
        return $this->belongsToMany(Camiseta::class, 'camiseta_talla');
    }
}
