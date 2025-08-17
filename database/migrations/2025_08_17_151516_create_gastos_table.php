<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gastos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('coche_id')->constrained('coches')->onDelete('cascade');
            $table->enum('tipo', ['gasoil', 'mantenimiento', 'peajes', 'parking', 'otros']);
            $table->date('fecha');
            $table->decimal('importe', 8, 2);
            $table->decimal('iva_porcentaje', 5, 2)->default(21.00);
            $table->string('proveedor')->nullable();
            $table->string('documento_url')->nullable(); // URL del ticket/factura
            // Campos específicos para gasoil
            $table->decimal('litros', 8, 2)->nullable();
            $table->decimal('precio_por_litro', 6, 3)->nullable();
            $table->integer('odometro_km')->nullable();
            $table->text('notas')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gastos');
    }
};