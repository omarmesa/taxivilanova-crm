<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tarifas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->text('descripcion')->nullable();
            $table->decimal('bajada_bandera', 6, 2);
            $table->decimal('precio_km', 6, 3);
            $table->decimal('precio_minuto', 6, 3);
            $table->decimal('suplemento_nocturno', 6, 2)->default(0);
            $table->decimal('suplemento_festivo', 6, 2)->default(0);
            $table->time('hora_inicio_nocturno')->default('22:00:00');
            $table->time('hora_fin_nocturno')->default('06:00:00');
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tarifas');
    }
};
