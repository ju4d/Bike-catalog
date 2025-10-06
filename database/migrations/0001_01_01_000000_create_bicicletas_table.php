<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up()
{
    Schema::create('bicicletas', function (Blueprint $table) {
        $table->id();
        $table->string('nombre');
        $table->string('marca');
        $table->string('tipo'); // Montaña, Ruta, Urbana, etc.
        $table->decimal('precio', 10, 2);
        $table->string('color');
        $table->integer('velocidades');
        $table->text('descripcion');
        $table->string('imagen')->nullable();
        $table->boolean('disponible')->default(true);
        $table->timestamps();
    });
}
};
