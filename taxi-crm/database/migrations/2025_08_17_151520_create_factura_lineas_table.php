<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('factura_lineas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('factura_id')->constrained('facturas')->onDelete('cascade');
            $table->foreignId('servicio_id')->constrained('servicios')->onDelete('cascade');
            $table->date('fecha');
            $table->string('origen');
            $table->string('destino');
            $table->decimal('importe_base', 8, 2);
            $table->decimal('peajes', 8, 2)->default(0);
            $table->decimal('suplementos', 8, 2)->default(0);
            $table->decimal('iva_porcentaje', 5, 2);
            $table->decimal('iva_importe', 8, 2);
            $table->decimal('total', 8, 2);
            $table->text('descripcion')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('factura_lineas');
    }
};
