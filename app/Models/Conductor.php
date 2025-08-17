<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Conductor extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'apellidos',
        'dni_nie',
        'telefono',
        'email',
        'activo',
        'tipo_contrato',
        'coste_hora',
        'carnet_caducidad'
    ];

    protected $casts = [
        'activo' => 'boolean',
        'coste_hora' => 'decimal:2',
        'carnet_caducidad' => 'date'
    ];

    public function turnos(): HasMany
    {
        return $this->hasMany(Turno::class);
    }

    public function servicios(): HasMany
    {
        return $this->hasMany(Servicio::class);
    }

    public function usuario(): HasOne
    {
        return $this->hasOne(User::class);
    }

    // Scope para conductores activos
    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }

    // Accessor para nombre completo
    public function getNombreCompletoAttribute()
    {
        return "{$this->nombre} {$this->apellidos}";
    }

    // Verificar si tiene turno activo
    public function getTurnoActivoAttribute()
    {
        return $this->turnos()->whereNull('fin_turno')->first();
    }

    // Verificar si el carnet está próximo a caducar (30 días)
    public function getCarnetProximoCaducarAttribute()
    {
        if (!$this->carnet_caducidad) return false;
        return $this->carnet_caducidad->diffInDays(now()) <= 30;
    }
}