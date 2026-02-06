<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('animals', function (Blueprint $table) {
            $table->id('id_animal');
            $table->string('nombre'); // no puede estar vacio
            $table->enum('tipo', ['perro', 'gato', 'hamster', 'conejo']); // desplegable
            $table->decimal('peso', 8, 2); // numero decimal
            $table->string('enfermedad');
            $table->longText('comentarios'); // texto largo para los comentarios

            // Si elimino un dueño, los animales del dueño tambien se deben de eliminar
            $table->foreignId('dueno_id')->references('id_persona')->on('duenos')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('animals');
    }
};
