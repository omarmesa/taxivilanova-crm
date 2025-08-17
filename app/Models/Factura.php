<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class Factura extends Model
{
    use HasFactory;

    protected $fillable = [
        'empresa_cliente_id',
        'numero',
        'serie',
        'fecha_emision',
        'fecha_vencimiento',
        'periodo_desde',
        'periodo_hasta',
        'estado',
        'base_imponible',
        'iva',
        'total',
        'metodo_envio',
        'pdf_url',
        'fecha_cobro',
        'importe_cobrado',
        'metodo_cobro',
        'observaciones'
    ];

    protected $casts = [
        'fecha_emision' => 'date',
        'fecha_vencimiento' => 'date',
        'periodo_desde' => 'date',
        'periodo_hasta' => 'date',
        'fecha_cobro' => 'date',
        'base_imponible' => 'decimal:2',
        'iva' => 'decimal:2',
        'total' => 'decimal:2',
        'importe_cobrado' => 'decimal:2'
    ];

    public function empresaCliente(): BelongsTo
    {
        return $this->belongsTo(EmpresaCliente::class);
    }

    public function lineas(): HasMany
    {
        return $this->hasMany(FacturaLinea::class);
    }

    // Scopes por estado
    public function scopeBorradores($query)
    {
        return $query->where('estado', 'borrador');
    }

    public function scopeEmitidas($query)
    {
        return $query->where('estado', 'emitida');
    }

    public function scopeCobradas($query)
    {
        return $query->where('estado', 'cobrada');
    }

    public function scopeVencidas($query)
    {
        return $query->where('estado', 'vencida')
                    ->orWhere(function($query) {
                        $query->where('estado', 'emitida')
                              ->where('fecha_vencimiento', '<', now());
                    });
    }

    // Generar número de factura automáticamente
    public static function generarNumeroFactura($serie = 'F')
    {
        $ultimaFactura = static::where('serie', $serie)
                              ->orderBy('numero', 'desc')
                              ->first();
        
        if (!$ultimaFactura) {
            return $serie . '001';
        }
        
        // Extraer el número de la última factura
        $ultimoNumero = (int) substr($ultimaFactura->numero, strlen($serie));
        $nuevoNumero = $ultimoNumero + 1;
        
        return $serie . str_pad($nuevoNumero, 3, '0', STR_PAD_LEFT);
    }

    // Calcular totales automáticamente
    public function calcularTotales()
    {
        $this->base_imponible = $this->lineas()->sum('importe_base');
        $this->iva = $this->lineas()->sum('iva_importe');
        $this->total = $this->base_imponible + $this->iva;
        $this->save();
    }

    // Verificar si está vencida
    public function getEstaVencidaAttribute()
    {
        return $this->estado === 'emitida' && $this->fecha_vencimiento < now();
    }

    // Días hasta vencimiento
    public function getDiasVencimientoAttribute()
    {
        if ($this->estado !== 'emitida') return null;
        
        return now()->diffInDays($this->fecha_vencimiento, false);
    }

    // Marcar como cobrada
    public function marcarCobrada($importe, $metodo, $fecha = null)
    {
        $this->estado = 'cobrada';
        $this->fecha_cobro = $fecha ?? now();
        $this->importe_cobrado = $importe;
        $this->metodo_cobro = $metodo;
        $this->save();
    }

    // Boot method para generar número automáticamente
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($factura) {
            if (!$factura->numero) {
                $factura->numero = static::generarNumeroFactura($factura->serie);
            }
        });
    }
}