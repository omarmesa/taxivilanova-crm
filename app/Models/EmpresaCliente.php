<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EmpresaCliente extends Model
{
    use HasFactory;

    protected $fillable = [
        'razon_social',
        'nif',
        'direccion_fiscal',
        'persona_contacto',
        'email_facturacion',
        'condiciones_pago',
        'activo'
    ];

    protected $casts = [
        'activo' => 'boolean'
    ];

    public function servicios(): HasMany
    {
        return $this->hasMany(Servicio::class);
    }

    public function facturas(): HasMany
    {
        return $this->hasMany(Factura::class);
    }

    // Scope para empresas activas
    public function scopeActivas($query)
    {
        return $query->where('activo', true);
    }

    // Obtener servicios no facturados
    public function serviciosNoFacturados()
    {
        return $this->servicios()->noFacturados()->completados();
    }

    // Calcular total facturado
    public function getTotalFacturadoAttribute()
    {
        return $this->facturas()->sum('total');
    }

    // Calcular total pendiente de cobro
    public function getTotalPendienteCobroAttribute()
    {
        return $this->facturas()->whereIn('estado', ['emitida', 'vencida'])->sum('total');
    }
}