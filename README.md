# 🚖 Taxi CRM - Sistema de Gestión para Empresa de Taxis

Una aplicación web CRM completa para empresas de taxis desarrollada con **Laravel 11** y **Filament 3**, que incluye panel de administración, sistema de operaciones/dispatch y aplicación móvil para conductores.

## 🚀 Características Principales

### 🏢 Gestión Empresarial
- **Gestión de Coches**: Registro de vehículos con licencias, documentación y control de estado
- **Gestión de Conductores**: Información personal, contratos, caducidad de carnets
- **Control de Turnos**: Fichaje de entrada/salida, cálculo automático de horas
- **Empresas Cliente B2B**: Gestión de clientes corporativos con condiciones especiales

### 🚗 Operaciones de Taxi
- **Servicios de Taxi**: Programación, asignación y seguimiento de viajes
- **Dispatch Board**: Calendario interactivo para asignación de servicios
- **Cálculo Automático**: Tarifas dinámicas con suplementos (nocturno, festivo, aeropuerto)
- **Métodos de Pago**: Contado, tarjeta, crédito empresarial

### 💰 Gestión Financiera
- **Control de Gastos**: Combustible, mantenimiento, peajes con adjuntos
- **Facturación B2B**: Generación automática de facturas PDF
- **Reportes**: Ingresos, ocupación, rentabilidad por vehículo/conductor
- **Dashboard**: KPIs en tiempo real con gráficos interactivos

### 👥 Roles y Permisos
- **Admin**: Acceso completo, configuración, usuarios
- **Operaciones/Dispatch**: Gestión de servicios, asignaciones, flota
- **Contabilidad**: Gastos, facturas, cobros, reportes financieros
- **Conductor**: App móvil para fichaje, servicios, gastos

## 🛠️ Stack Tecnológico

### Backend
- **Laravel 11**: Framework PHP robusto y escalable
- **Filament 3**: Panel de administración moderno y potente
- **PostgreSQL**: Base de datos relacional para reportes complejos
- **Brick/Money**: Manejo preciso de importes y cálculos financieros
- **Laravel Sanctum**: Autenticación API para app móvil

### Frontend Web
- **Filament**: Interfaz administrativa con componentes avanzados
- **Livewire**: Interactividad en tiempo real
- **TailwindCSS**: Diseño moderno y responsive

### Aplicación Móvil (Próximamente)
- **React Native + Expo**: App nativa multiplataforma
- **Cámara**: Captura de tickets y documentos
- **Geolocalización**: Ubicación de inicio/fin de turno
- **Notificaciones Push**: Servicios asignados en tiempo real

## 📋 Entidades del Sistema

### 🚗 Coche
- Matrícula (única)
- Número de licencia (único)
- Marca, modelo, año
- Estado activo/inactivo
- Documento de licencia

### 👤 Conductor
- Información personal (nombre, DNI, teléfono, email)
- Tipo de contrato y coste por hora
- Fecha de caducidad del carnet
- Estado activo/inactivo

### ⏰ Turno
- Conductor y coche asignado
- Hora inicio/fin con cálculo automático
- Ubicación de inicio/fin (opcional)
- Notas del turno

### 🛣️ Servicio
- Fecha/hora programada
- Direcciones origen/destino
- Cliente (particular o empresa)
- Conductor y coche asignado
- Estado: programado → en_curso → completado/cancelado
- Precios: base + peajes + suplementos + IVA
- Método de cobro

### 🏢 Empresa Cliente
- Razón social y NIF
- Dirección fiscal y contacto
- Email de facturación
- Condiciones de pago

### 💸 Gasto
- Tipo: gasoil, mantenimiento, peajes, parking, otros
- Importe con IVA y proveedor
- Para gasoil: litros, precio/litro, odómetro
- Documento adjunto obligatorio

### 📄 Factura
- Numeración automática por series
- Período de facturación
- Estados: borrador → emitida → cobrada/vencida
- Líneas de servicios incluidos
- Generación PDF automática

### 💰 Tarifa
- Bajada de bandera
- Precio por km y por minuto
- Suplementos nocturno/festivo
- Horarios configurables

## 🔧 Instalación

### Requisitos Previos
- PHP 8.1+
- Composer
- Node.js 16+
- PostgreSQL 13+ (o SQLite para desarrollo)

### Instalación Paso a Paso

1. **Clonar el repositorio**
```bash
git clone <repository-url>
cd taxi-crm
```

2. **Instalar dependencias PHP**
```bash
composer install
```

3. **Configurar entorno**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Configurar base de datos**
```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=taxi_crm
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

5. **Ejecutar migraciones y seeders**
```bash
php artisan migrate --seed
```

6. **Crear usuario administrador**
```bash
php artisan tinker
User::create([
    'name' => 'Admin',
    'email' => 'admin@taxicrm.com',
    'password' => bcrypt('password'),
    'rol' => 'admin',
    'activo' => true
]);
```

7. **Iniciar servidor**
```bash
php artisan serve
```

8. **Acceder al sistema**
- URL: `http://localhost:8000/admin`
- Email: `admin@taxicrm.com`
- Password: `password`

## 📊 Funcionalidades Principales

### Dashboard Operativo
- **KPIs en Tiempo Real**: Ingresos, servicios, ocupación
- **Turnos Activos**: Conductores trabajando y disponibles
- **Servicios Pendientes**: Programados y en curso
- **Alertas**: Carnets próximos a caducar, facturas vencidas

### Gestión de Servicios
- **Creación Rápida**: Formulario optimizado con cálculo automático
- **Asignación Inteligente**: Solo conductores con turno activo
- **Estados Dinámicos**: Transiciones controladas con validaciones
- **Filtros Avanzados**: Por estado, conductor, cliente, fecha

### Control Financiero
- **Cálculo Automático**: Precios con tarifas, suplementos e IVA
- **Gastos con Adjuntos**: Obligatorios para combustible y mantenimiento
- **Facturación B2B**: Generación automática por períodos
- **Reportes Detallados**: Rentabilidad, ocupación, costes

### Validaciones de Negocio
- Un conductor solo puede tener un turno activo
- No se puede iniciar servicio sin turno activo
- No se puede cerrar turno con servicios en curso
- Facturas con numeración secuencial sin huecos
- Precios calculados automáticamente con IVA

## 🎯 Flujos de Trabajo Principales

### 1. Inicio de Jornada
1. Conductor inicia turno (con geolocalización opcional)
2. Sistema asigna coche y valida disponibilidad
3. Conductor ve servicios programados en app móvil

### 2. Gestión de Servicios
1. Operador crea servicio (manual o telefónico)
2. Asigna conductor/coche disponible
3. Conductor acepta y navega al origen
4. Inicia servicio → Completa con detalles finales
5. Sistema calcula precio final automáticamente

### 3. Facturación Empresarial
1. Contabilidad selecciona empresa y período
2. Sistema lista servicios no facturados
3. Genera factura PDF con líneas detalladas
4. Envía por email automáticamente
5. Registra cobro cuando se produce

### 4. Control de Gastos
1. Conductor registra gasto con foto del ticket
2. Para combustible: litros, precio/litro, odómetro
3. Sistema calcula consumo y tendencias
4. Contabilidad revisa y aprueba

## 📱 Aplicación Móvil (Roadmap)

### Funcionalidades Planificadas
- **Fichaje**: Inicio/fin turno con geolocalización
- **Servicios**: Lista del día, navegación, finalización
- **Gastos**: Registro rápido con cámara
- **Notificaciones**: Servicios asignados, alertas
- **Offline**: Funcionamiento sin conexión básico

### Tecnología
- React Native + Expo
- Autenticación con Sanctum
- Sincronización automática
- Mapas integrados (Google/Apple)

## 🔒 Seguridad

- **Autenticación**: Laravel Sanctum para API
- **Roles Granulares**: Permisos específicos por funcionalidad
- **Auditoría**: Registro de cambios importantes
- **Validaciones**: Reglas de negocio estrictas
- **RGPD**: Gestión de datos personales

## 📈 Reportes y Analytics

### Dashboard Principal
- Ingresos diarios/mensuales
- Servicios por estado
- Ocupación de flota
- Conductores activos

### Reportes Detallados
- **Rentabilidad**: Por coche, conductor, período
- **Ocupación**: Tiempo en servicio vs disponible
- **Gastos**: Combustible, mantenimiento por vehículo
- **Facturación**: Pendientes, vencidas, cobradas

### Exportaciones
- CSV/Excel para análisis externo
- PDFs de facturas y reportes
- Integración futura con sistemas contables

## 🚀 Roadmap

### Versión Actual (MVP)
- ✅ Gestión básica de entidades
- ✅ Servicios y turnos
- ✅ Facturación B2B
- ✅ Dashboard con KPIs
- ✅ Control de gastos

### Próximas Versiones

#### v1.1 - App Móvil
- Aplicación React Native
- Fichaje con geolocalización
- Gestión de servicios móvil
- Notificaciones push

#### v1.2 - Funcionalidades Avanzadas
- Tarifas por zonas/tramos
- Integración con mapas (rutas optimizadas)
- Reportes avanzados
- Exportación a sistemas contables

#### v1.3 - Automatización
- Asignación automática de servicios
- Facturación automática
- Alertas y notificaciones
- API pública para integraciones

#### v2.0 - Escalabilidad
- Multi-empresa (SaaS)
- Portal cliente self-service
- Pagos online (Stripe)
- Business Intelligence avanzado

## 🤝 Contribución

1. Fork del proyecto
2. Crear rama feature (`git checkout -b feature/nueva-funcionalidad`)
3. Commit cambios (`git commit -am 'Añadir nueva funcionalidad'`)
4. Push a la rama (`git push origin feature/nueva-funcionalidad`)
5. Crear Pull Request

## 📝 Licencia

Este proyecto está bajo la licencia MIT. Ver archivo `LICENSE` para más detalles.

## 🆘 Soporte

Para soporte técnico o consultas:
- **Documentación**: Ver carpeta `/docs`
- **Issues**: Crear issue en GitHub
- **Email**: soporte@taxicrm.com

## 🏆 Créditos

Desarrollado con ❤️ usando:
- [Laravel](https://laravel.com/)
- [Filament](https://filamentphp.com/)
- [TailwindCSS](https://tailwindcss.com/)
- [Heroicons](https://heroicons.com/)

---

**Taxi CRM** - Modernizando la gestión de empresas de taxi 🚖✨