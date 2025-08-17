<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Coche;
use App\Models\Conductor;
use App\Models\EmpresaCliente;
use App\Models\Tarifa;
use App\Models\Servicio;
use App\Models\Turno;
use App\Models\Gasto;
use App\Models\Factura;
use App\Models\FacturaLinea;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class TaxiCrmSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear usuario administrador
        $adminUser = User::create([
            'name' => 'Administrador',
            'email' => 'admin@taxicrm.com',
            'password' => Hash::make('password'),
            'rol' => 'admin',
            'activo' => true,
        ]);

        // Crear coches
        $coches = [
            [
                'matricula' => '1234-ABC',
                'numero_licencia' => 'LIC-001',
                'marca' => 'Toyota',
                'modelo' => 'Prius',
                'año' => 2022,
                'activo' => true,
            ],
            [
                'matricula' => '5678-DEF',
                'numero_licencia' => 'LIC-002',
                'marca' => 'Nissan',
                'modelo' => 'Leaf',
                'año' => 2021,
                'activo' => true,
            ],
            [
                'matricula' => '9012-GHI',
                'numero_licencia' => 'LIC-003',
                'marca' => 'Mercedes',
                'modelo' => 'E-Class',
                'año' => 2020,
                'activo' => true,
            ],
            [
                'matricula' => '3456-JKL',
                'numero_licencia' => 'LIC-004',
                'marca' => 'BMW',
                'modelo' => '320d',
                'año' => 2019,
                'activo' => true,
            ],
            [
                'matricula' => '7890-MNO',
                'numero_licencia' => 'LIC-005',
                'marca' => 'Volkswagen',
                'modelo' => 'Passat',
                'año' => 2018,
                'activo' => false,
            ],
        ];

        foreach ($coches as $cocheData) {
            Coche::create($cocheData);
        }

        // Crear conductores
        $conductores = [
            [
                'nombre' => 'Juan',
                'apellidos' => 'García López',
                'dni_nie' => '12345678A',
                'telefono' => '666111222',
                'email' => 'juan.garcia@taxicrm.com',
                'activo' => true,
                'tipo_contrato' => 'Indefinido',
                'coste_hora' => 15.50,
                'carnet_caducidad' => Carbon::now()->addYears(2),
            ],
            [
                'nombre' => 'María',
                'apellidos' => 'Rodríguez Martín',
                'dni_nie' => '87654321B',
                'telefono' => '666333444',
                'email' => 'maria.rodriguez@taxicrm.com',
                'activo' => true,
                'tipo_contrato' => 'Indefinido',
                'coste_hora' => 16.00,
                'carnet_caducidad' => Carbon::now()->addMonths(6),
            ],
            [
                'nombre' => 'Carlos',
                'apellidos' => 'Fernández Ruiz',
                'dni_nie' => '11223344C',
                'telefono' => '666555666',
                'email' => 'carlos.fernandez@taxicrm.com',
                'activo' => true,
                'tipo_contrato' => 'Temporal',
                'coste_hora' => 14.75,
                'carnet_caducidad' => Carbon::now()->addYears(1),
            ],
            [
                'nombre' => 'Ana',
                'apellidos' => 'Sánchez Torres',
                'dni_nie' => '55667788D',
                'telefono' => '666777888',
                'email' => 'ana.sanchez@taxicrm.com',
                'activo' => true,
                'tipo_contrato' => 'Indefinido',
                'coste_hora' => 15.25,
                'carnet_caducidad' => Carbon::now()->addDays(20), // Próximo a caducar
            ],
            [
                'nombre' => 'Pedro',
                'apellidos' => 'Jiménez Morales',
                'dni_nie' => '99887766E',
                'telefono' => '666999000',
                'email' => 'pedro.jimenez@taxicrm.com',
                'activo' => true,
                'tipo_contrato' => 'Indefinido',
                'coste_hora' => 15.75,
                'carnet_caducidad' => Carbon::now()->addYears(3),
            ],
            [
                'nombre' => 'Laura',
                'apellidos' => 'Díaz Herrera',
                'dni_nie' => '44556677F',
                'telefono' => '666222333',
                'email' => 'laura.diaz@taxicrm.com',
                'activo' => true,
                'tipo_contrato' => 'Temporal',
                'coste_hora' => 14.50,
                'carnet_caducidad' => Carbon::now()->addMonths(8),
            ],
            [
                'nombre' => 'Miguel',
                'apellidos' => 'López González',
                'dni_nie' => '66778899G',
                'telefono' => '666444555',
                'email' => 'miguel.lopez@taxicrm.com',
                'activo' => true,
                'tipo_contrato' => 'Indefinido',
                'coste_hora' => 16.25,
                'carnet_caducidad' => Carbon::now()->addYears(2),
            ],
            [
                'nombre' => 'Isabel',
                'apellidos' => 'Martín Vázquez',
                'dni_nie' => '33445566H',
                'telefono' => '666666777',
                'email' => 'isabel.martin@taxicrm.com',
                'activo' => false,
                'tipo_contrato' => 'Temporal',
                'coste_hora' => 14.00,
                'carnet_caducidad' => Carbon::now()->subMonths(2), // Caducado
            ],
        ];

        foreach ($conductores as $conductorData) {
            Conductor::create($conductorData);
        }

        // Crear usuarios para conductores
        $conductoresCreados = Conductor::all();
        foreach ($conductoresCreados->take(6) as $index => $conductor) {
            User::create([
                'name' => $conductor->nombre . ' ' . $conductor->apellidos,
                'email' => $conductor->email,
                'password' => Hash::make('password'),
                'rol' => 'conductor',
                'conductor_id' => $conductor->id,
                'activo' => $conductor->activo,
            ]);
        }

        // Crear usuarios operaciones y contabilidad
        User::create([
            'name' => 'Operador Principal',
            'email' => 'operaciones@taxicrm.com',
            'password' => Hash::make('password'),
            'rol' => 'operaciones',
            'activo' => true,
        ]);

        User::create([
            'name' => 'Contable Principal',
            'email' => 'contabilidad@taxicrm.com',
            'password' => Hash::make('password'),
            'rol' => 'contabilidad',
            'activo' => true,
        ]);

        // Crear empresas cliente
        $empresas = [
            [
                'razon_social' => 'Hotel Gran Vía S.L.',
                'nif' => 'B12345678',
                'direccion_fiscal' => 'Gran Vía 123, 28013 Madrid',
                'persona_contacto' => 'Roberto Sánchez',
                'email_facturacion' => 'facturacion@hotelgranvia.com',
                'condiciones_pago' => '30 días',
                'activo' => true,
            ],
            [
                'razon_social' => 'Transportes Rápidos S.A.',
                'nif' => 'A87654321',
                'direccion_fiscal' => 'Calle Industria 45, 28040 Madrid',
                'persona_contacto' => 'Carmen López',
                'email_facturacion' => 'admin@transportesrapidos.com',
                'condiciones_pago' => '15 días',
                'activo' => true,
            ],
            [
                'razon_social' => 'Clínica San Rafael',
                'nif' => 'B11223344',
                'direccion_fiscal' => 'Avenida de la Salud 78, 28020 Madrid',
                'persona_contacto' => 'Dr. Fernando Ruiz',
                'email_facturacion' => 'administracion@clinicasanrafael.com',
                'condiciones_pago' => '60 días',
                'activo' => true,
            ],
            [
                'razon_social' => 'Corporación ABC S.L.',
                'nif' => 'B55667788',
                'direccion_fiscal' => 'Plaza de Negocios 12, 28050 Madrid',
                'persona_contacto' => 'Ana Martínez',
                'email_facturacion' => 'facturas@corporacionabc.com',
                'condiciones_pago' => '45 días',
                'activo' => true,
            ],
        ];

        foreach ($empresas as $empresaData) {
            EmpresaCliente::create($empresaData);
        }

        // Crear tarifa por defecto
        Tarifa::create([
            'nombre' => 'Tarifa Estándar',
            'descripcion' => 'Tarifa estándar para servicios de taxi',
            'bajada_bandera' => 2.50,
            'precio_km' => 1.15,
            'precio_minuto' => 0.25,
            'suplemento_nocturno' => 3.00,
            'suplemento_festivo' => 2.50,
            'hora_inicio_nocturno' => '22:00:00',
            'hora_fin_nocturno' => '06:00:00',
            'activo' => true,
        ]);

        // Crear servicios de ejemplo
        $this->crearServicios();

        // Crear gastos de ejemplo
        $this->crearGastos();

        // Crear turnos de ejemplo
        $this->crearTurnos();
    }

    private function crearServicios()
    {
        $conductores = Conductor::where('activo', true)->get();
        $coches = Coche::where('activo', true)->get();
        $empresas = EmpresaCliente::where('activo', true)->get();

        $servicios = [
            [
                'fecha_hora' => Carbon::now()->subDays(2)->setHour(8)->setMinute(30),
                'origen_direccion' => 'Aeropuerto Madrid-Barajas T4',
                'destino_direccion' => 'Hotel Ritz, Plaza de la Lealtad 5, Madrid',
                'estado' => 'completado',
                'precio_base' => 45.00,
                'peajes' => json_encode([6.50]),
                'suplementos' => json_encode(['aeropuerto' => 5.50]),
                'iva_porcentaje' => 10.00,
                'metodo_cobro' => 'tarjeta',
            ],
            [
                'fecha_hora' => Carbon::now()->subDays(1)->setHour(14)->setMinute(15),
                'origen_direccion' => 'Gran Vía 28, Madrid',
                'destino_direccion' => 'Hospital Gregorio Marañón',
                'estado' => 'completado',
                'precio_base' => 18.50,
                'peajes' => json_encode([]),
                'suplementos' => json_encode([]),
                'iva_porcentaje' => 10.00,
                'metodo_cobro' => 'contado',
            ],
            [
                'fecha_hora' => Carbon::now()->setHour(9)->setMinute(0),
                'origen_direccion' => 'Estación de Atocha',
                'destino_direccion' => 'Oficinas Azca, Paseo de la Castellana',
                'estado' => 'programado',
                'precio_base' => 22.00,
                'peajes' => json_encode([]),
                'suplementos' => json_encode([]),
                'iva_porcentaje' => 10.00,
                'metodo_cobro' => 'credito',
            ],
            [
                'fecha_hora' => Carbon::now()->addHour()->setMinute(30),
                'origen_direccion' => 'Plaza Mayor, Madrid',
                'destino_direccion' => 'Aeropuerto Madrid-Barajas T1',
                'estado' => 'programado',
                'precio_base' => 38.00,
                'peajes' => json_encode([6.50]),
                'suplementos' => json_encode(['aeropuerto' => 5.50]),
                'iva_porcentaje' => 10.00,
                'metodo_cobro' => 'tarjeta',
            ],
        ];

        foreach ($servicios as $index => $servicioData) {
            $conductor = $conductores->get($index % $conductores->count());
            $coche = $coches->get($index % $coches->count());
            $empresa = $index < 2 ? $empresas->first() : null;

            Servicio::create(array_merge($servicioData, [
                'conductor_id' => $conductor->id,
                'coche_id' => $coche->id,
                'empresa_cliente_id' => $empresa?->id,
            ]));
        }
    }

    private function crearGastos()
    {
        $coches = Coche::where('activo', true)->get();

        $gastos = [
            [
                'tipo' => 'gasoil',
                'fecha' => Carbon::now()->subDays(3),
                'importe' => 65.40,
                'iva_porcentaje' => 21.00,
                'proveedor' => 'Estación Repsol Gran Vía',
                'litros' => 45.50,
                'precio_por_litro' => 1.437,
                'odometro_km' => 125430,
            ],
            [
                'tipo' => 'mantenimiento',
                'fecha' => Carbon::now()->subWeek(),
                'importe' => 180.00,
                'iva_porcentaje' => 21.00,
                'proveedor' => 'Taller Mecánico López',
                'notas' => 'Cambio de aceite y filtros',
            ],
            [
                'tipo' => 'gasoil',
                'fecha' => Carbon::now()->subDays(1),
                'importe' => 58.20,
                'iva_porcentaje' => 21.00,
                'proveedor' => 'Estación BP Castellana',
                'litros' => 40.80,
                'precio_por_litro' => 1.426,
                'odometro_km' => 125680,
            ],
        ];

        foreach ($gastos as $index => $gastoData) {
            Gasto::create(array_merge($gastoData, [
                'coche_id' => $coches->get($index % $coches->count())->id,
            ]));
        }
    }

    private function crearTurnos()
    {
        $conductores = Conductor::where('activo', true)->take(3)->get();
        $coches = Coche::where('activo', true)->take(3)->get();

        // Turno finalizado de ayer
        Turno::create([
            'conductor_id' => $conductores[0]->id,
            'coche_id' => $coches[0]->id,
            'inicio_turno' => Carbon::yesterday()->setHour(6)->setMinute(0),
            'fin_turno' => Carbon::yesterday()->setHour(14)->setMinute(30),
            'horas_totales' => 8.5,
            'ubicacion_inicio' => 'Base Central',
            'ubicacion_fin' => 'Base Central',
        ]);

        // Turno activo
        Turno::create([
            'conductor_id' => $conductores[1]->id,
            'coche_id' => $coches[1]->id,
            'inicio_turno' => Carbon::now()->subHours(3),
            'fin_turno' => null,
            'ubicacion_inicio' => 'Base Central',
        ]);

        // Otro turno activo
        Turno::create([
            'conductor_id' => $conductores[2]->id,
            'coche_id' => $coches[2]->id,
            'inicio_turno' => Carbon::now()->subHours(2),
            'fin_turno' => null,
            'ubicacion_inicio' => 'Aeropuerto T4',
        ]);
    }
}
