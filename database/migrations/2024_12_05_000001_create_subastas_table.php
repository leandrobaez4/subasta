<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subastas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_vendedor');
            $table->text('descripcion');
            $table->decimal('precio_inicial', 10, 2);
            $table->dateTime('fecha_realizacion');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subastas');
    }
};
