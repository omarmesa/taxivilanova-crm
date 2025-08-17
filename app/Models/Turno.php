<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class Turno extends Model
{
    use HasFactory;

    protected $fillable = [
        'conductor_id',
        'coche_id',
        'inicio_turno',
        'fin_turno',
        'horas_totales',
        'ubicacion_inicio',
        'ubicacion_fin',
        'notas'
    ];

    protected $casts = [
        'inicio_turno' => 'datetime',
        'fin_turno' => 'datetime',
        'horas_totales' => 'decimal:2'
    ];

    public function conductor(): BelongsTo
    {
        return $this->belongsTo(Conductor::class);
    }

    public function coche(): BelongsTo
    {
        return $this->belongsTo(Coche::class);
    }

    public function servicios(): HasMany
    {
        return $this->hasMany(Servicio::class, 'conductor_id', 'conductor_id')
                    ->whereBetween('fecha_hora', [$this->inicio_turno, $this->fin_turno ?? now()]);
    }

    // Scope para turnos activos
    public function scopeActivos($query)
    {
        return $query->whereNull('fin_turno');
    }

    // Calcular horas automáticamente al finalizar turno
    public function calcularHoras()
    {
        if ($this->fin_turno) {
            $inicio = Carbon::parse($this->inicio_turno);
            $fin = Carbon::parse($this->fin_turno);
            $this->horas_totales = $fin->diffInMinutes($inicio) / 60;
            $this->save();
        }
    }

    // Verificar si se puede cerrar el turno
    public function puedeFinalizarTurno()
    {
        return !$this->servicios()->where('estado', 'en_curso')->exists();
    }

    // Accessor para estado del turno
    public function getEstadoAttribute()
    {
        return $this->fin_turno ? 'finalizado' : 'activo';
    }
}