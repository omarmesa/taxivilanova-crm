<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'rol',
        'conductor_id',
        'activo'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'activo' => 'boolean'
    ];

    public function conductor(): BelongsTo
    {
        return $this->belongsTo(Conductor::class);
    }

    // Scopes por rol
    public function scopeAdmins($query)
    {
        return $query->where('rol', 'admin');
    }

    public function scopeOperaciones($query)
    {
        return $query->where('rol', 'operaciones');
    }

    public function scopeContabilidad($query)
    {
        return $query->where('rol', 'contabilidad');
    }

    public function scopeConductores($query)
    {
        return $query->where('rol', 'conductor');
    }

    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }

    // Verificar permisos por rol
    public function esAdmin()
    {
        return $this->rol === 'admin';
    }

    public function esOperaciones()
    {
        return $this->rol === 'operaciones' || $this->esAdmin();
    }

    public function esContabilidad()
    {
        return $this->rol === 'contabilidad' || $this->esAdmin();
    }

    public function esConductor()
    {
        return $this->rol === 'conductor';
    }

    // Verificar si puede acceder al panel de administración
    public function puedeAccederPanel()
    {
        return in_array($this->rol, ['admin', 'operaciones', 'contabilidad']);
    }
}