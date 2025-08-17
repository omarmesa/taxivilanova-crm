<?php

namespace App\Services;

use App\Models\Turno;
use App\Models\Conductor;
use App\Models\Coche;
use App\Models\Servicio;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class TurnoService
{
    /**
     * Iniciar un nuevo turno para un conductor
     */
    public function iniciarTurno(Conductor $conductor, Coche $coche, array $data = [])
    {
        // Validar que el conductor no tenga un turno activo
        if ($conductor->turno_activo) {
            throw ValidationException::withMessages([
                'conductor' => 'El conductor ya tiene un turno activo.'
            ]);
        }

        // Validar que el coche no esté siendo usado en otro turno activo
        $turnoActivoCoche = Turno::where('coche_id', $coche->id)
                                 ->whereNull('fin_turno')
                                 ->first();
        
        if ($turnoActivoCoche) {
            throw ValidationException::withMessages([
                'coche' => 'El coche ya está asignado a otro turno activo.'
            ]);
        }

        // Validar que conductor y coche estén activos
        if (!$conductor->activo) {
            throw ValidationException::withMessages([
                'conductor' => 'El conductor no está activo.'
            ]);
        }

        if (!$coche->activo) {
            throw ValidationException::withMessages([
                'coche' => 'El coche no está activo.'
            ]);
        }

        // Crear el turno
        $turno = Turno::create([
            'conductor_id' => $conductor->id,
            'coche_id' => $coche->id,
            'inicio_turno' => $data['inicio_turno'] ?? now(),
            'ubicacion_inicio' => $data['ubicacion_inicio'] ?? null,
            'notas' => $data['notas'] ?? null,
        ]);

        return $turno;
    }

    /**
     * Finalizar un turno existente
     */
    public function finalizarTurno(Turno $turno, array $data = [])
    {
        // Validar que el turno esté activo
        if ($turno->fin_turno) {
            throw ValidationException::withMessages([
                'turno' => 'El turno ya está finalizado.'
            ]);
        }

        // Validar que no haya servicios en curso
        if (!$turno->puedeFinalizarTurno()) {
            throw ValidationException::withMessages([
                'turno' => 'No se puede finalizar el turno. Hay servicios en curso.'
            ]);
        }

        // Finalizar el turno
        $turno->update([
            'fin_turno' => $data['fin_turno'] ?? now(),
            'ubicacion_fin' => $data['ubicacion_fin'] ?? null,
            'notas' => $data['notas'] ?? $turno->notas,
        ]);

        // Calcular horas automáticamente
        $turno->calcularHoras();

        return $turno;
    }

    /**
     * Obtener estadísticas de un turno
     */
    public function obtenerEstadisticasTurno(Turno $turno)
    {
        $servicios = $turno->servicios;
        
        return [
            'total_servicios' => $servicios->count(),
            'servicios_completados' => $servicios->where('estado', 'completado')->count(),
            'servicios_cancelados' => $servicios->where('estado', 'cancelado')->count(),
            'ingresos_totales' => $servicios->where('estado', 'completado')->sum('precio_total'),
            'km_recorridos' => $servicios->sum('km_estimados'),
            'tiempo_en_servicio' => $servicios->sum('tiempo_estimado_min'),
            'horas_turno' => $turno->horas_totales,
            'ocupacion_porcentaje' => $turno->horas_totales ? 
                round(($servicios->sum('tiempo_estimado_min') / 60) / $turno->horas_totales * 100, 2) : 0,
        ];
    }

    /**
     * Validar si un conductor puede iniciar un turno
     */
    public function puedeIniciarTurno(Conductor $conductor)
    {
        // Verificar si está activo
        if (!$conductor->activo) {
            return [
                'puede' => false,
                'razon' => 'El conductor no está activo.'
            ];
        }

        // Verificar si no tiene turno activo
        if ($conductor->turno_activo) {
            return [
                'puede' => false,
                'razon' => 'El conductor ya tiene un turno activo.'
            ];
        }

        // Verificar caducidad del carnet (próximo a caducar en 7 días)
        if ($conductor->carnet_caducidad && $conductor->carnet_caducidad->diffInDays(now()) <= 7) {
            return [
                'puede' => false,
                'razon' => 'El carnet del conductor está próximo a caducar o ha caducado.'
            ];
        }

        return [
            'puede' => true,
            'razon' => null
        ];
    }

    /**
     * Obtener turnos activos
     */
    public function getTurnosActivos()
    {
        return Turno::with(['conductor', 'coche'])
                    ->whereNull('fin_turno')
                    ->orderBy('inicio_turno', 'desc')
                    ->get();
    }

    /**
     * Obtener resumen diario de turnos
     */
    public function getResumenDiario($fecha = null)
    {
        $fecha = $fecha ? Carbon::parse($fecha) : now();
        
        $turnos = Turno::with(['conductor', 'coche'])
                       ->whereDate('inicio_turno', $fecha)
                       ->get();

        $turnosActivos = $turnos->whereNull('fin_turno');
        $turnosFinalizados = $turnos->whereNotNull('fin_turno');

        return [
            'fecha' => $fecha->format('d/m/Y'),
            'total_turnos' => $turnos->count(),
            'turnos_activos' => $turnosActivos->count(),
            'turnos_finalizados' => $turnosFinalizados->count(),
            'horas_totales' => $turnosFinalizados->sum('horas_totales'),
            'promedio_horas' => $turnosFinalizados->count() ? 
                round($turnosFinalizados->sum('horas_totales') / $turnosFinalizados->count(), 2) : 0,
            'conductores_trabajando' => $turnosActivos->count(),
            'coches_en_uso' => $turnosActivos->pluck('coche_id')->unique()->count(),
        ];
    }
}