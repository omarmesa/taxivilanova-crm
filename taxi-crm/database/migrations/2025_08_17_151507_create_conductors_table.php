<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('conductors', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('apellidos');
            $table->string('dni_nie')->unique();
            $table->string('telefono');
            $table->string('email')->unique();
            $table->boolean('activo')->default(true);
            $table->string('tipo_contrato')->nullable();
            $table->decimal('coste_hora', 8, 2)->nullable();
            $table->date('carnet_caducidad')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('conductors');
    }
};
