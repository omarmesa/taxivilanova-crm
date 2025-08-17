<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('empresa_clientes', function (Blueprint $table) {
            $table->id();
            $table->string('razon_social');
            $table->string('nif')->unique();
            $table->text('direccion_fiscal');
            $table->string('persona_contacto')->nullable();
            $table->string('email_facturacion');
            $table->string('condiciones_pago')->default('30 días');
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('empresa_clientes');
    }
};
