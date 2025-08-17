<?php

namespace App\Services;

use App\Models\Servicio;
use App\Models\Conductor;
use App\Models\Coche;
use App\Models\EmpresaCliente;
use App\Models\Tarifa;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class ServicioService
{
    /**
     * Crear un nuevo servicio
     */
    public function crearServicio(array $data)
    {
        // Validaciones de negocio
        $this->validarCreacionServicio($data);

        // Calcular precio si no se proporciona
        if (!isset($data['precio_base']) && isset($data['km_estimados'], $data['tiempo_estimado_min'])) {
            $precios = $this->calcularPrecioConTarifa(
                $data['km_estimados'],
                $data['tiempo_estimado_min'],
                $data['fecha_hora'] ?? now()
            );
            $data['precio_base'] = $precios['precio_base'];
            if (!isset($data['suplementos'])) {
                $data['suplementos'] = $precios['suplementos'];
            }
        }

        // Crear el servicio
        $servicio = Servicio::create($data);

        return $servicio;
    }

    /**
     * Iniciar un servicio
     */
    public function iniciarServicio(Servicio $servicio)
    {
        // Validar que el servicio esté programado
        if ($servicio->estado !== 'programado') {
            throw ValidationException::withMessages([
                'servicio' => 'Solo se pueden iniciar servicios programados.'
            ]);
        }

        // Validar que el conductor tenga turno activo
        if (!$servicio->conductor->turno_activo) {
            throw ValidationException::withMessages([
                'conductor' => 'El conductor debe tener un turno activo para iniciar el servicio.'
            ]);
        }

        $servicio->update(['estado' => 'en_curso']);

        return $servicio;
    }

    /**
     * Completar un servicio
     */
    public function completarServicio(Servicio $servicio, array $data = [])
    {
        // Validar que el servicio esté en curso
        if ($servicio->estado !== 'en_curso') {
            throw ValidationException::withMessages([
                'servicio' => 'Solo se pueden completar servicios en curso.'
            ]);
        }

        // Actualizar datos del servicio si se proporcionan
        if (isset($data['peajes'])) {
            $servicio->peajes = $data['peajes'];
        }
        
        if (isset($data['suplementos'])) {
            $servicio->suplementos = $data['suplementos'];
        }

        if (isset($data['precio_base'])) {
            $servicio->precio_base = $data['precio_base'];
        }

        if (isset($data['metodo_cobro'])) {
            $servicio->metodo_cobro = $data['metodo_cobro'];
        }

        if (isset($data['observaciones'])) {
            $servicio->observaciones = $data['observaciones'];
        }

        // Recalcular precio total
        $servicio->calcularPrecioTotal();
        
        $servicio->estado = 'completado';
        $servicio->save();

        return $servicio;
    }

    /**
     * Cancelar un servicio
     */
    public function cancelarServicio(Servicio $servicio, string $motivo = null)
    {
        // Validar que el servicio no esté completado
        if ($servicio->estado === 'completado') {
            throw ValidationException::withMessages([
                'servicio' => 'No se puede cancelar un servicio completado.'
            ]);
        }

        $servicio->update([
            'estado' => 'cancelado',
            'observaciones' => $motivo ? "Cancelado: {$motivo}" : 'Cancelado'
        ]);

        return $servicio;
    }

    /**
     * Calcular precio usando tarifa
     */
    public function calcularPrecioConTarifa($km, $minutos, $fechaHora = null)
    {
        $tarifa = Tarifa::porDefecto();
        
        if (!$tarifa) {
            throw ValidationException::withMessages([
                'tarifa' => 'No hay tarifa configurada.'
            ]);
        }

        return $tarifa->calcularPrecioBase($km, $minutos, $fechaHora);
    }

    /**
     * Asignar conductor y coche a un servicio
     */
    public function asignarConductorYCoche(Servicio $servicio, Conductor $conductor, Coche $coche)
    {
        // Validar que el conductor tenga turno activo
        if (!$conductor->turno_activo) {
            throw ValidationException::withMessages([
                'conductor' => 'El conductor debe tener un turno activo.'
            ]);
        }

        // Validar que el coche del turno coincida
        if ($conductor->turno_activo->coche_id !== $coche->id) {
            throw ValidationException::withMessages([
                'coche' => 'El coche debe coincidir con el asignado al turno del conductor.'
            ]);
        }

        $servicio->update([
            'conductor_id' => $conductor->id,
            'coche_id' => $coche->id,
        ]);

        return $servicio;
    }

    /**
     * Obtener servicios disponibles para facturar
     */
    public function getServiciosParaFacturar(EmpresaCliente $empresa, $fechaDesde = null, $fechaHasta = null)
    {
        $query = Servicio::where('empresa_cliente_id', $empresa->id)
                         ->where('estado', 'completado')
                         ->noFacturados();

        if ($fechaDesde) {
            $query->whereDate('fecha_hora', '>=', $fechaDesde);
        }

        if ($fechaHasta) {
            $query->whereDate('fecha_hora', '<=', $fechaHasta);
        }

        return $query->orderBy('fecha_hora')->get();
    }

    /**
     * Obtener estadísticas de servicios
     */
    public function getEstadisticas($fechaDesde = null, $fechaHasta = null)
    {
        $query = Servicio::query();

        if ($fechaDesde) {
            $query->whereDate('fecha_hora', '>=', $fechaDesde);
        }

        if ($fechaHasta) {
            $query->whereDate('fecha_hora', '<=', $fechaHasta);
        }

        $servicios = $query->get();

        return [
            'total_servicios' => $servicios->count(),
            'servicios_completados' => $servicios->where('estado', 'completado')->count(),
            'servicios_cancelados' => $servicios->where('estado', 'cancelado')->count(),
            'servicios_en_curso' => $servicios->where('estado', 'en_curso')->count(),
            'servicios_programados' => $servicios->where('estado', 'programado')->count(),
            'ingresos_totales' => $servicios->where('estado', 'completado')->sum('precio_total'),
            'ingreso_promedio' => $servicios->where('estado', 'completado')->avg('precio_total'),
            'km_totales' => $servicios->sum('km_estimados'),
            'tiempo_total_min' => $servicios->sum('tiempo_estimado_min'),
            'servicios_contado' => $servicios->where('metodo_cobro', 'contado')->count(),
            'servicios_tarjeta' => $servicios->where('metodo_cobro', 'tarjeta')->count(),
            'servicios_credito' => $servicios->where('metodo_cobro', 'credito')->count(),
            'servicios_no_facturados' => $servicios->where('estado', 'completado')->whereDoesntHave('facturaLineas')->count(),
        ];
    }

    /**
     * Validar creación de servicio
     */
    private function validarCreacionServicio(array $data)
    {
        // Validar que si se asigna conductor, tenga turno activo
        if (isset($data['conductor_id'])) {
            $conductor = Conductor::find($data['conductor_id']);
            if ($conductor && !$conductor->turno_activo) {
                throw ValidationException::withMessages([
                    'conductor_id' => 'El conductor debe tener un turno activo.'
                ]);
            }
        }

        // Validar fechas futuras para servicios programados
        if (isset($data['fecha_hora'])) {
            $fechaServicio = Carbon::parse($data['fecha_hora']);
            if ($fechaServicio->isPast() && (!isset($data['estado']) || $data['estado'] === 'programado')) {
                throw ValidationException::withMessages([
                    'fecha_hora' => 'No se pueden programar servicios en fechas pasadas.'
                ]);
            }
        }

        // Validar que empresa cliente esté activa
        if (isset($data['empresa_cliente_id'])) {
            $empresa = EmpresaCliente::find($data['empresa_cliente_id']);
            if ($empresa && !$empresa->activo) {
                throw ValidationException::withMessages([
                    'empresa_cliente_id' => 'La empresa cliente no está activa.'
                ]);
            }
        }
    }

    /**
     * Obtener servicios del día para un conductor
     */
    public function getServiciosDelDia(Conductor $conductor, $fecha = null)
    {
        $fecha = $fecha ? Carbon::parse($fecha) : now();

        return Servicio::where('conductor_id', $conductor->id)
                      ->whereDate('fecha_hora', $fecha)
                      ->orderBy('fecha_hora')
                      ->get();
    }

    /**
     * Calcular métricas de ocupación para un período
     */
    public function calcularOcupacion($fechaDesde = null, $fechaHasta = null)
    {
        $fechaDesde = $fechaDesde ? Carbon::parse($fechaDesde) : now()->startOfMonth();
        $fechaHasta = $fechaHasta ? Carbon::parse($fechaHasta) : now()->endOfMonth();

        // Obtener todos los turnos del período
        $turnos = \App\Models\Turno::with('servicios')
                                  ->whereBetween('inicio_turno', [$fechaDesde, $fechaHasta])
                                  ->whereNotNull('fin_turno')
                                  ->get();

        $totalHorasTurno = $turnos->sum('horas_totales');
        $totalMinutosServicio = $turnos->flatMap->servicios
                                      ->where('estado', 'completado')
                                      ->sum('tiempo_estimado_min');

        $horasServicio = $totalMinutosServicio / 60;
        $ocupacionPorcentaje = $totalHorasTurno > 0 ? 
            round(($horasServicio / $totalHorasTurno) * 100, 2) : 0;

        return [
            'total_turnos' => $turnos->count(),
            'horas_totales_turno' => $totalHorasTurno,
            'horas_en_servicio' => round($horasServicio, 2),
            'ocupacion_porcentaje' => $ocupacionPorcentaje,
            'promedio_servicios_por_turno' => $turnos->count() > 0 ? 
                round($turnos->flatMap->servicios->where('estado', 'completado')->count() / $turnos->count(), 2) : 0,
        ];
    }
}