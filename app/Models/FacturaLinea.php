<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FacturaLinea extends Model
{
    use HasFactory;

    protected $fillable = [
        'factura_id',
        'servicio_id',
        'fecha',
        'origen',
        'destino',
        'importe_base',
        'peajes',
        'suplementos',
        'iva_porcentaje',
        'iva_importe',
        'total',
        'descripcion'
    ];

    protected $casts = [
        'fecha' => 'date',
        'importe_base' => 'decimal:2',
        'peajes' => 'decimal:2',
        'suplementos' => 'decimal:2',
        'iva_porcentaje' => 'decimal:2',
        'iva_importe' => 'decimal:2',
        'total' => 'decimal:2'
    ];

    public function factura(): BelongsTo
    {
        return $this->belongsTo(Factura::class);
    }

    public function servicio(): BelongsTo
    {
        return $this->belongsTo(Servicio::class);
    }

    // Crear línea desde servicio
    public static function crearDesdeServicio(Servicio $servicio, Factura $factura)
    {
        $linea = new static([
            'factura_id' => $factura->id,
            'servicio_id' => $servicio->id,
            'fecha' => $servicio->fecha_hora->toDateString(),
            'origen' => $servicio->origen_direccion,
            'destino' => $servicio->destino_direccion,
            'importe_base' => $servicio->precio_base,
            'peajes' => $servicio->total_peajes,
            'suplementos' => $servicio->total_suplementos,
            'iva_porcentaje' => $servicio->iva_porcentaje,
            'descripcion' => "Servicio de taxi {$servicio->origen_direccion} → {$servicio->destino_direccion}"
        ]);
        
        // Calcular IVA e importe total
        $subtotal = $linea->importe_base + $linea->peajes + $linea->suplementos;
        $linea->iva_importe = $subtotal * ($linea->iva_porcentaje / 100);
        $linea->total = $subtotal + $linea->iva_importe;
        
        $linea->save();
        return $linea;
    }
}