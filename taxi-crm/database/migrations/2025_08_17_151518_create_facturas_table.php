<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('facturas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('empresa_cliente_id')->constrained('empresa_clientes')->onDelete('cascade');
            $table->string('numero')->unique();
            $table->string('serie')->default('F');
            $table->date('fecha_emision');
            $table->date('fecha_vencimiento');
            $table->date('periodo_desde');
            $table->date('periodo_hasta');
            $table->enum('estado', ['borrador', 'emitida', 'cobrada', 'vencida'])->default('borrador');
            $table->decimal('base_imponible', 10, 2);
            $table->decimal('iva', 10, 2);
            $table->decimal('total', 10, 2);
            $table->enum('metodo_envio', ['email', 'portal'])->default('email');
            $table->string('pdf_url')->nullable();
            $table->date('fecha_cobro')->nullable();
            $table->decimal('importe_cobrado', 10, 2)->nullable();
            $table->string('metodo_cobro')->nullable();
            $table->text('observaciones')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('facturas');
    }
};
