<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('turnos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('conductor_id')->constrained('conductors')->onDelete('cascade');
            $table->foreignId('coche_id')->constrained('coches')->onDelete('cascade');
            $table->timestamp('inicio_turno');
            $table->timestamp('fin_turno')->nullable();
            $table->decimal('horas_totales', 5, 2)->nullable();
            $table->string('ubicacion_inicio')->nullable();
            $table->string('ubicacion_fin')->nullable();
            $table->text('notas')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('turnos');
    }
};
