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
        // schema::create es el comando para 'crear tabla'
    Schema::create('usuarios', function (Blueprint $table) {
        
        // id primario autoincremental (pk)
        $table->id(); 
        
        // campo para el nombre (varchar)
        $table->string('nombre'); 
        
        // campo para el correo, 'unique' evita correos duplicados
        $table->string('correo')->unique(); 
        
        // campo para telefono, 'nullable' permite que este vacio
        $table->string('telefono')->nullable(); 
        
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
        Schema::dropIfExists('usuarios');
    }
};
