<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Talla;

class Camiseta extends Model
{
    use SoftDeletes;

    protected $table = 'camisetas';

    protected $fillable = [
        'titulo',
        'club',
        'pais',
        'tipo',
        'color',
        'precio',
        'codigo_sku',
        'detalles',
    ];

    /*
    |----------------------------------------
    | RELACIÓN: CAMISETA ↔ TALLAS (M:N)
    |----------------------------------------
    */
    public function tallas()
    {
        return $this->belongsToMany(Talla::class, 'camiseta_talla');
    }

    /*
    |----------------------------------------
    | PRECIO FINAL
    |----------------------------------------
    */
    public function getPrecioFinal()
    {
        return $this->precio;
    }
}
