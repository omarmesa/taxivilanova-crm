<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Gasto extends Model
{
    use HasFactory;

    protected $fillable = [
        'coche_id',
        'tipo',
        'fecha',
        'importe',
        'iva_porcentaje',
        'proveedor',
        'documento_url',
        'litros',
        'precio_por_litro',
        'odometro_km',
        'notas'
    ];

    protected $casts = [
        'fecha' => 'date',
        'importe' => 'decimal:2',
        'iva_porcentaje' => 'decimal:2',
        'litros' => 'decimal:2',
        'precio_por_litro' => 'decimal:3',
        'odometro_km' => 'integer'
    ];

    public function coche(): BelongsTo
    {
        return $this->belongsTo(Coche::class);
    }

    // Scopes por tipo de gasto
    public function scopeGasoil($query)
    {
        return $query->where('tipo', 'gasoil');
    }

    public function scopeMantenimiento($query)
    {
        return $query->where('tipo', 'mantenimiento');
    }

    public function scopePeajes($query)
    {
        return $query->where('tipo', 'peajes');
    }

    // Calcular el total con IVA
    public function getTotalConIvaAttribute()
    {
        $iva = $this->importe * ($this->iva_porcentaje / 100);
        return $this->importe + $iva;
    }

    // Verificar si es gasto de combustible
    public function getEsGasoilAttribute()
    {
        return $this->tipo === 'gasoil';
    }

    // Calcular consumo por 100km (solo para gasoil)
    public function getConsumoPor100KmAttribute()
    {
        if ($this->tipo !== 'gasoil' || !$this->litros || !$this->km_recorridos) {
            return null;
        }
        
        return ($this->litros / $this->km_recorridos) * 100;
    }

    // Validación: gasoil debe tener documento
    public function requiereDocumento()
    {
        return in_array($this->tipo, ['gasoil', 'mantenimiento']);
    }
}