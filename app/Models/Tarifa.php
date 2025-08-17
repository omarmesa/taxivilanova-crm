<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Tarifa extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'descripcion',
        'bajada_bandera',
        'precio_km',
        'precio_minuto',
        'suplemento_nocturno',
        'suplemento_festivo',
        'hora_inicio_nocturno',
        'hora_fin_nocturno',
        'activo'
    ];

    protected $casts = [
        'bajada_bandera' => 'decimal:2',
        'precio_km' => 'decimal:3',
        'precio_minuto' => 'decimal:3',
        'suplemento_nocturno' => 'decimal:2',
        'suplemento_festivo' => 'decimal:2',
        'hora_inicio_nocturno' => 'datetime:H:i:s',
        'hora_fin_nocturno' => 'datetime:H:i:s',
        'activo' => 'boolean'
    ];

    // Scope para tarifas activas
    public function scopeActivas($query)
    {
        return $query->where('activo', true);
    }

    // Calcular precio base para un servicio
    public function calcularPrecioBase($km, $minutos, $fechaHora = null)
    {
        $fechaHora = $fechaHora ?? now();
        
        // Precio base
        $precio = $this->bajada_bandera;
        $precio += $km * $this->precio_km;
        $precio += $minutos * $this->precio_minuto;
        
        // Verificar suplementos
        $suplementos = [];
        
        // Suplemento nocturno
        if ($this->esHorarioNocturno($fechaHora)) {
            $suplementos['nocturno'] = $this->suplemento_nocturno;
        }
        
        // Suplemento festivo
        if ($this->esFestivo($fechaHora)) {
            $suplementos['festivo'] = $this->suplemento_festivo;
        }
        
        return [
            'precio_base' => $precio,
            'suplementos' => $suplementos,
            'total_suplementos' => array_sum($suplementos),
            'precio_con_suplementos' => $precio + array_sum($suplementos)
        ];
    }

    // Verificar si es horario nocturno
    public function esHorarioNocturno($fechaHora)
    {
        $hora = Carbon::parse($fechaHora)->format('H:i:s');
        $inicioNocturno = Carbon::parse($this->hora_inicio_nocturno)->format('H:i:s');
        $finNocturno = Carbon::parse($this->hora_fin_nocturno)->format('H:i:s');
        
        if ($inicioNocturno > $finNocturno) {
            // El horario nocturno cruza medianoche
            return $hora >= $inicioNocturno || $hora <= $finNocturno;
        } else {
            return $hora >= $inicioNocturno && $hora <= $finNocturno;
        }
    }

    // Verificar si es día festivo (simplificado)
    public function esFestivo($fechaHora)
    {
        $fecha = Carbon::parse($fechaHora);
        
        // Domingos
        if ($fecha->dayOfWeek === Carbon::SUNDAY) {
            return true;
        }
        
        // Festivos nacionales básicos (se puede ampliar)
        $festivos = [
            '01-01', // Año Nuevo
            '05-01', // Día del Trabajo
            '12-25', // Navidad
        ];
        
        return in_array($fecha->format('m-d'), $festivos);
    }

    // Obtener tarifa por defecto
    public static function porDefecto()
    {
        return static::activas()->first() ?? static::first();
    }
}