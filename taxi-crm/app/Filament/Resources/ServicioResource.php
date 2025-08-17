<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ServicioResource\Pages;
use App\Models\Servicio;
use App\Models\Conductor;
use App\Models\Coche;
use App\Models\EmpresaCliente;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Actions\Action;
use Filament\Notifications\Notification;

class ServicioResource extends Resource
{
    protected static ?string $model = Servicio::class;

    protected static ?string $navigationIcon = 'heroicon-o-truck';

    protected static ?string $navigationLabel = 'Servicios';

    protected static ?string $modelLabel = 'Servicio';

    protected static ?string $pluralModelLabel = 'Servicios';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Información del Servicio')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Forms\Components\DateTimePicker::make('fecha_hora')
                                    ->label('Fecha y Hora')
                                    ->required()
                                    ->default(now()),
                                    
                                Forms\Components\Select::make('estado')
                                    ->options([
                                        'programado' => 'Programado',
                                        'en_curso' => 'En Curso',
                                        'completado' => 'Completado',
                                        'cancelado' => 'Cancelado',
                                    ])
                                    ->default('programado')
                                    ->required(),
                            ]),
                            
                        Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('origen_direccion')
                                    ->label('Dirección de Origen')
                                    ->required()
                                    ->maxLength(255),
                                    
                                Forms\Components\TextInput::make('destino_direccion')
                                    ->label('Dirección de Destino')
                                    ->required()
                                    ->maxLength(255),
                            ]),
                    ]),

                Section::make('Asignación')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                Forms\Components\Select::make('empresa_cliente_id')
                                    ->label('Empresa Cliente')
                                    ->relationship('empresaCliente', 'razon_social')
                                    ->searchable()
                                    ->preload()
                                    ->nullable(),
                                    
                                Forms\Components\Select::make('conductor_id')
                                    ->label('Conductor')
                                    ->relationship('conductor', 'nombre')
                                    ->searchable()
                                    ->preload()
                                    ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->nombre} {$record->apellidos}")
                                    ->nullable(),
                                    
                                Forms\Components\Select::make('coche_id')
                                    ->label('Coche')
                                    ->relationship('coche', 'matricula')
                                    ->searchable()
                                    ->preload()
                                    ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->marca} {$record->modelo} ({$record->matricula})")
                                    ->nullable(),
                            ]),
                    ]),

                Section::make('Información de Tarifa')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                Forms\Components\TextInput::make('km_estimados')
                                    ->label('Km Estimados')
                                    ->numeric()
                                    ->step(0.01)
                                    ->suffix('km'),
                                    
                                Forms\Components\TextInput::make('tiempo_estimado_min')
                                    ->label('Tiempo Estimado')
                                    ->numeric()
                                    ->suffix('min'),
                                    
                                Forms\Components\TextInput::make('tarifa_base')
                                    ->label('Tarifa Base')
                                    ->numeric()
                                    ->step(0.01)
                                    ->prefix('€'),
                            ]),
                    ]),

                Section::make('Precios')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('precio_base')
                                    ->label('Precio Base')
                                    ->required()
                                    ->numeric()
                                    ->step(0.01)
                                    ->prefix('€'),
                                    
                                Forms\Components\TextInput::make('iva_porcentaje')
                                    ->label('IVA %')
                                    ->required()
                                    ->numeric()
                                    ->step(0.01)
                                    ->default(10.00)
                                    ->suffix('%'),
                            ]),
                            
                        Grid::make(1)
                            ->schema([
                                Forms\Components\Repeater::make('peajes')
                                    ->label('Peajes')
                                    ->simple(
                                        Forms\Components\TextInput::make('importe')
                                            ->numeric()
                                            ->step(0.01)
                                            ->prefix('€')
                                    )
                                    ->defaultItems(0),
                                    
                                Forms\Components\Repeater::make('suplementos')
                                    ->label('Suplementos')
                                    ->schema([
                                        Forms\Components\TextInput::make('concepto')
                                            ->required(),
                                        Forms\Components\TextInput::make('importe')
                                            ->numeric()
                                            ->step(0.01)
                                            ->prefix('€')
                                            ->required(),
                                    ])
                                    ->defaultItems(0),
                            ]),
                            
                        Grid::make(2)
                            ->schema([
                                Forms\Components\Select::make('metodo_cobro')
                                    ->label('Método de Cobro')
                                    ->options([
                                        'contado' => 'Contado',
                                        'tarjeta' => 'Tarjeta',
                                        'credito' => 'Crédito',
                                    ])
                                    ->default('contado')
                                    ->required(),
                                    
                                Forms\Components\TextInput::make('precio_total')
                                    ->label('Precio Total')
                                    ->numeric()
                                    ->step(0.01)
                                    ->prefix('€')
                                    ->disabled()
                                    ->dehydrated(),
                            ]),
                    ]),

                Section::make('Observaciones')
                    ->schema([
                        Forms\Components\Textarea::make('observaciones')
                            ->label('Observaciones')
                            ->rows(3)
                            ->maxLength(1000),
                    ])
                    ->collapsible(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('fecha_hora')
                    ->label('Fecha/Hora')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
                    
                Tables\Columns\BadgeColumn::make('estado')
                    ->label('Estado')
                    ->colors([
                        'warning' => 'programado',
                        'primary' => 'en_curso',
                        'success' => 'completado',
                        'danger' => 'cancelado',
                    ]),
                    
                Tables\Columns\TextColumn::make('origen_direccion')
                    ->label('Origen')
                    ->limit(30)
                    ->tooltip(function (Tables\Columns\TextColumn $column): ?string {
                        $state = $column->getState();
                        return strlen($state) > 30 ? $state : null;
                    }),
                    
                Tables\Columns\TextColumn::make('destino_direccion')
                    ->label('Destino')
                    ->limit(30)
                    ->tooltip(function (Tables\Columns\TextColumn $column): ?string {
                        $state = $column->getState();
                        return strlen($state) > 30 ? $state : null;
                    }),
                    
                Tables\Columns\TextColumn::make('conductor.nombre_completo')
                    ->label('Conductor')
                    ->searchable(['conductors.nombre', 'conductors.apellidos']),
                    
                Tables\Columns\TextColumn::make('coche.nombre_completo')
                    ->label('Coche')
                    ->searchable(['coches.marca', 'coches.modelo', 'coches.matricula']),
                    
                Tables\Columns\TextColumn::make('empresaCliente.razon_social')
                    ->label('Cliente')
                    ->searchable()
                    ->toggleable(),
                    
                Tables\Columns\TextColumn::make('precio_total')
                    ->label('Total')
                    ->money('EUR')
                    ->sortable(),
                    
                Tables\Columns\IconColumn::make('facturado')
                    ->label('Facturado')
                    ->boolean()
                    ->toggleable(),
                    
                Tables\Columns\TextColumn::make('metodo_cobro')
                    ->label('Cobro')
                    ->badge()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('estado')
                    ->options([
                        'programado' => 'Programado',
                        'en_curso' => 'En Curso',
                        'completado' => 'Completado',
                        'cancelado' => 'Cancelado',
                    ]),
                    
                SelectFilter::make('conductor_id')
                    ->label('Conductor')
                    ->relationship('conductor', 'nombre')
                    ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->nombre} {$record->apellidos}"),
                    
                SelectFilter::make('empresa_cliente_id')
                    ->label('Cliente')
                    ->relationship('empresaCliente', 'razon_social'),
                    
                Tables\Filters\Filter::make('no_facturados')
                    ->label('No Facturados')
                    ->query(fn (Builder $query): Builder => $query->noFacturados()),
            ])
            ->actions([
                Action::make('iniciar')
                    ->label('Iniciar')
                    ->icon('heroicon-o-play')
                    ->color('primary')
                    ->visible(fn (Servicio $record) => $record->estado === 'programado')
                    ->action(function (Servicio $record) {
                        $record->update(['estado' => 'en_curso']);
                        Notification::make()
                            ->title('Servicio iniciado')
                            ->success()
                            ->send();
                    }),
                    
                Action::make('completar')
                    ->label('Completar')
                    ->icon('heroicon-o-check')
                    ->color('success')
                    ->visible(fn (Servicio $record) => $record->estado === 'en_curso')
                    ->action(function (Servicio $record) {
                        $record->update(['estado' => 'completado']);
                        Notification::make()
                            ->title('Servicio completado')
                            ->success()
                            ->send();
                    }),
                    
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('fecha_hora', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListServicios::route('/'),
            'create' => Pages\CreateServicio::route('/create'),
            'edit' => Pages\EditServicio::route('/{record}/edit'),
        ];
    }
}
