<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    use HasFactory;

    // definimos los campos que se pueden llenar para este modelo
    protected $fillable = [
        'producto',
        'cantidad',
        'total',
        'id_usuario',
    ];

    /**
     * define la relacion inversa 'pertenece a'
     * un pedido pertenece a un solo usuario
     */
    public function usuario()
    {
        // este pedido 'pertenece a' (belongsto) un modelo 'usuario'
        // laravel usara el 'id_usuario' de esta tabla para buscarlo
        return $this->belongsTo(Usuario::class, 'id_usuario');
    }
}
