<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Servicio;
use App\Models\Conductor;
use App\Models\Coche;
use App\Models\Turno;
use App\Services\ServicioService;
use Carbon\Carbon;

class TaxiStatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $servicioService = new ServicioService();
        
        // Estadísticas del día
        $estadisticasHoy = $servicioService->getEstadisticas(
            now()->startOfDay(),
            now()->endOfDay()
        );

        // Estadísticas del mes
        $estadisticasMes = $servicioService->getEstadisticas(
            now()->startOfMonth(),
            now()->endOfMonth()
        );

        // Turnos activos
        $turnosActivos = Turno::whereNull('fin_turno')->count();
        
        // Conductores disponibles (activos sin turno)
        $conductoresDisponibles = Conductor::where('activo', true)
                                          ->whereDoesntHave('turnos', fn($q) => $q->whereNull('fin_turno'))
                                          ->count();

        // Servicios pendientes
        $serviciosPendientes = Servicio::whereIn('estado', ['programado', 'en_curso'])->count();

        return [
            Stat::make('Ingresos Hoy', '€' . number_format($estadisticasHoy['ingresos_totales'], 2))
                ->description('Total facturado hoy')
                ->descriptionIcon('heroicon-m-currency-euro')
                ->color('success')
                ->chart([
                    $estadisticasHoy['ingresos_totales'] * 0.7,
                    $estadisticasHoy['ingresos_totales'] * 0.8,
                    $estadisticasHoy['ingresos_totales'] * 0.9,
                    $estadisticasHoy['ingresos_totales'],
                ]),

            Stat::make('Servicios Hoy', $estadisticasHoy['servicios_completados'])
                ->description($estadisticasHoy['servicios_cancelados'] . ' cancelados')
                ->descriptionIcon('heroicon-m-truck')
                ->color('primary')
                ->chart([
                    max(1, $estadisticasHoy['servicios_completados'] - 3),
                    max(1, $estadisticasHoy['servicios_completados'] - 2),
                    max(1, $estadisticasHoy['servicios_completados'] - 1),
                    $estadisticasHoy['servicios_completados'],
                ]),

            Stat::make('Turnos Activos', $turnosActivos)
                ->description($conductoresDisponibles . ' conductores disponibles')
                ->descriptionIcon('heroicon-m-users')
                ->color($turnosActivos > 0 ? 'warning' : 'danger'),

            Stat::make('Servicios Pendientes', $serviciosPendientes)
                ->description('Programados y en curso')
                ->descriptionIcon('heroicon-m-clock')
                ->color($serviciosPendientes > 0 ? 'info' : 'success'),

            Stat::make('Ingresos Mes', '€' . number_format($estadisticasMes['ingresos_totales'], 2))
                ->description('Total del mes actual')
                ->descriptionIcon('heroicon-m-calendar')
                ->color('success'),

            Stat::make('Ocupación', $this->calcularOcupacionHoy() . '%')
                ->description('Tiempo en servicio vs turno')
                ->descriptionIcon('heroicon-m-chart-bar')
                ->color($this->calcularOcupacionHoy() > 70 ? 'success' : 'warning'),
        ];
    }

    private function calcularOcupacionHoy(): int
    {
        $servicioService = new ServicioService();
        $ocupacion = $servicioService->calcularOcupacion(
            now()->startOfDay(),
            now()->endOfDay()
        );

        return (int) $ocupacion['ocupacion_porcentaje'];
    }

    protected function getColumns(): int
    {
        return 3;
    }
}