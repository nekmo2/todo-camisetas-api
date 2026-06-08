<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cliente extends Model
{
    use SoftDeletes;

    protected $table = 'clientes';

    protected $fillable = [
        'nombre_comercial',
        'rut',
        'direccion',
        'categoria',
        'contacto_nombre',
        'contacto_email',
        'porcentaje_oferta',
    ];

    /*
    |----------------------------------------
    | RELACIÓN: CLIENTE ↔ CAMISETAS (lógica futura)
    |----------------------------------------
    */
    public function camisetas()
    {
        return $this->hasMany(Camiseta::class);
    }
}
