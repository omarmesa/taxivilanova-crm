<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Coche extends Model
{
    use HasFactory;

    protected $fillable = [
        'matricula',
        'numero_licencia',
        'marca',
        'modelo',
        'año',
        'activo',
        'licencia_documento_url'
    ];

    protected $casts = [
        'activo' => 'boolean',
        'año' => 'integer'
    ];

    public function turnos(): HasMany
    {
        return $this->hasMany(Turno::class);
    }

    public function servicios(): HasMany
    {
        return $this->hasMany(Servicio::class);
    }

    public function gastos(): HasMany
    {
        return $this->hasMany(Gasto::class);
    }

    // Scope para coches activos
    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }

    // Accessor para nombre completo
    public function getNombreCompletoAttribute()
    {
        return "{$this->marca} {$this->modelo} ({$this->matricula})";
    }
}