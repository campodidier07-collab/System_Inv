<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

#[Fillable([
    'nombre',
    'nit_documento',
    'telefono',
    'email',
    'direccion',
    'contacto',
    'estado'
])]

class Provedor extends Model
{
    use HasFactory;

    protected $table = 'proveedores';

    /*
    |--------------------------------------------------------------------------
    | RELACIONES
    |--------------------------------------------------------------------------
    */

    // Aquí agregarás las relaciones cuando las necesites.
    // Por ejemplo, si un proveedor tiene muchas compras:
    //
    // public function compras()
    // {
    //     return $this->hasMany(Compra::class);
    // }
}