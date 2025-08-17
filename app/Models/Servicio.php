<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Servicio extends Model
{
    use HasFactory;

    protected $fillable = [
        'fecha_hora',
        'origen_direccion',
        'destino_direccion',
        'empresa_cliente_id',
        'conductor_id',
        'coche_id',
        'estado',
        'tarifa_base',
        'km_estimados',
        'tiempo_estimado_min',
        'precio_base',
        'peajes',
        'suplementos',
        'iva_porcentaje',
        'precio_total',
        'metodo_cobro',
        'observaciones'
    ];

    protected $casts = [
        'fecha_hora' => 'datetime',
        'tarifa_base' => 'decimal:2',
        'km_estimados' => 'decimal:2',
        'precio_base' => 'decimal:2',
        'peajes' => 'array',
        'suplementos' => 'array',
        'iva_porcentaje' => 'decimal:2',
        'precio_total' => 'decimal:2',
        'tiempo_estimado_min' => 'integer'
    ];

    public function empresaCliente(): BelongsTo
    {
        return $this->belongsTo(EmpresaCliente::class);
    }

    public function conductor(): BelongsTo
    {
        return $this->belongsTo(Conductor::class);
    }

    public function coche(): BelongsTo
    {
        return $this->belongsTo(Coche::class);
    }

    public function facturaLineas(): HasMany
    {
        return $this->hasMany(FacturaLinea::class);
    }

    // Scopes
    public function scopeProgramados($query)
    {
        return $query->where('estado', 'programado');
    }

    public function scopeEnCurso($query)
    {
        return $query->where('estado', 'en_curso');
    }

    public function scopeCompletados($query)
    {
        return $query->where('estado', 'completado');
    }

    public function scopeNoFacturados($query)
    {
        return $query->whereDoesntHave('facturaLineas');
    }

    // Calcular precio total automáticamente
    public function calcularPrecioTotal()
    {
        $totalPeajes = is_array($this->peajes) ? array_sum($this->peajes) : 0;
        $totalSuplemetos = is_array($this->suplementos) ? array_sum($this->suplementos) : 0;
        
        $subtotal = $this->precio_base + $totalPeajes + $totalSuplemetos;
        $iva = $subtotal * ($this->iva_porcentaje / 100);
        
        $this->precio_total = $subtotal + $iva;
        return $this->precio_total;
    }

    // Verificar si está facturado
    public function getFacturadoAttribute()
    {
        return $this->facturaLineas()->exists();
    }

    // Accessor para obtener total de peajes
    public function getTotalPeajesAttribute()
    {
        return is_array($this->peajes) ? array_sum($this->peajes) : 0;
    }

    // Accessor para obtener total de suplementos
    public function getTotalSuplementosAttribute()
    {
        return is_array($this->suplementos) ? array_sum($this->suplementos) : 0;
    }

    // Boot method para calcular precio automáticamente
    protected static function boot()
    {
        parent::boot();
        
        static::saving(function ($servicio) {
            $servicio->calcularPrecioTotal();
        });
    }
}