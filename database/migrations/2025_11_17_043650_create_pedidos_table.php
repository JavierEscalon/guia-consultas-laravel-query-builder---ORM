<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pedidos', function (Blueprint $table) {
            // id primario autoincremental (pk)
        $table->id(); 
        
        // campo para el nombre del producto
        $table->string('producto'); 
        
        // campo para la cantidad (tipo entero)
        $table->integer('cantidad'); 
        
        // campo para el total. usamos 'decimal' para dinero (8 digitos total, 2 decimales)
        $table->decimal('total', 8, 2); 
        
        // --- aqui definimos la llave foranea (fk) ---

        // esta es la forma corta y moderna en laravel
        // 1. crea la columna 'id_usuario' (bigint unsigned)
        // 2. le dice que es una llave foranea que apunta al 'id' en la tabla 'usuarios'
        $table->foreignId('id_usuario')->constrained('usuarios');
        
        // campos 'created_at' y 'updated_at' automaticos
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pedidos');
    }
};
