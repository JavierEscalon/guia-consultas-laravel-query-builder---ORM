<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    use HasFactory;

    // definimos los campos que se pueden llenar masivamente
    // esto es por seguridad, para evitar que alguien intente
    // guardar datos en campos que no debe, como 'es_admin'
    protected $fillable = [
        'nombre',
        'correo',
        'telefono',
    ];


    /**
     * define la relacion 'uno a muchos'
     * un usuario puede tener muchos pedidos
     */
    public function pedidos()
    {
        // este usuario 'tiene muchos' (hasmany) modelos de tipo 'pedido'
        // laravel buscara automaticamente el 'id_usuario' en la tabla pedidos
        return $this->hasMany(Pedido::class, 'id_usuario');
    }

    
}
