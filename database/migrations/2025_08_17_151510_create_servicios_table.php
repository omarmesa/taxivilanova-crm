<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('servicios', function (Blueprint $table) {
            $table->id();
            $table->timestamp('fecha_hora');
            $table->string('origen_direccion');
            $table->string('destino_direccion');
            $table->foreignId('empresa_cliente_id')->nullable()->constrained('empresa_clientes')->onDelete('set null');
            $table->foreignId('conductor_id')->nullable()->constrained('conductors')->onDelete('set null');
            $table->foreignId('coche_id')->nullable()->constrained('coches')->onDelete('set null');
            $table->enum('estado', ['programado', 'en_curso', 'completado', 'cancelado'])->default('programado');
            $table->decimal('tarifa_base', 8, 2)->nullable();
            $table->decimal('km_estimados', 8, 2)->nullable();
            $table->integer('tiempo_estimado_min')->nullable();
            $table->decimal('precio_base', 8, 2);
            $table->json('peajes')->nullable(); // Array de peajes
            $table->json('suplementos')->nullable(); // Array de suplementos (nocturno, maletas, festivo)
            $table->decimal('iva_porcentaje', 5, 2)->default(10.00);
            $table->decimal('precio_total', 8, 2);
            $table->enum('metodo_cobro', ['contado', 'tarjeta', 'credito'])->default('contado');
            $table->text('observaciones')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('servicios');
    }
};