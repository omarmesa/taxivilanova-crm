<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ConductorResource\Pages;
use App\Models\Conductor;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;
use Filament\Tables\Filters\TernaryFilter;
use Illuminate\Database\Eloquent\Builder;

class ConductorResource extends Resource
{
    protected static ?string $model = Conductor::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationLabel = 'Conductores';

    protected static ?string $modelLabel = 'Conductor';

    protected static ?string $pluralModelLabel = 'Conductores';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Información Personal')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('nombre')
                                    ->required()
                                    ->maxLength(255),
                                    
                                Forms\Components\TextInput::make('apellidos')
                                    ->required()
                                    ->maxLength(255),
                            ]),
                            
                        Grid::make(3)
                            ->schema([
                                Forms\Components\TextInput::make('dni_nie')
                                    ->label('DNI/NIE')
                                    ->required()
                                    ->unique(ignoreRecord: true)
                                    ->maxLength(20),
                                    
                                Forms\Components\TextInput::make('telefono')
                                    ->tel()
                                    ->required()
                                    ->maxLength(20),
                                    
                                Forms\Components\TextInput::make('email')
                                    ->email()
                                    ->required()
                                    ->unique(ignoreRecord: true)
                                    ->maxLength(255),
                            ]),
                    ]),

                Section::make('Información Laboral')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                Forms\Components\Toggle::make('activo')
                                    ->default(true),
                                    
                                Forms\Components\TextInput::make('tipo_contrato')
                                    ->label('Tipo de Contrato')
                                    ->maxLength(255),
                                    
                                Forms\Components\TextInput::make('coste_hora')
                                    ->label('Coste por Hora')
                                    ->numeric()
                                    ->step(0.01)
                                    ->prefix('€'),
                            ]),
                            
                        Forms\Components\DatePicker::make('carnet_caducidad')
                            ->label('Fecha Caducidad Carnet')
                            ->displayFormat('d/m/Y'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nombre_completo')
                    ->label('Nombre Completo')
                    ->searchable(['nombre', 'apellidos'])
                    ->sortable(['nombre', 'apellidos']),
                    
                Tables\Columns\TextColumn::make('dni_nie')
                    ->label('DNI/NIE')
                    ->searchable(),
                    
                Tables\Columns\TextColumn::make('telefono')
                    ->searchable(),
                    
                Tables\Columns\TextColumn::make('email')
                    ->searchable(),
                    
                Tables\Columns\IconColumn::make('activo')
                    ->boolean(),
                    
                Tables\Columns\TextColumn::make('tipo_contrato')
                    ->label('Contrato')
                    ->toggleable(isToggledHiddenByDefault: true),
                    
                Tables\Columns\TextColumn::make('coste_hora')
                    ->label('€/hora')
                    ->money('EUR')
                    ->toggleable(),
                    
                Tables\Columns\TextColumn::make('carnet_caducidad')
                    ->label('Caducidad Carnet')
                    ->date('d/m/Y')
                    ->color(fn ($state) => $state && $state->diffInDays(now()) <= 30 ? 'danger' : null)
                    ->tooltip(fn ($state) => $state && $state->diffInDays(now()) <= 30 ? 'Carnet próximo a caducar' : null),
                    
                Tables\Columns\IconColumn::make('turno_activo')
                    ->label('En Turno')
                    ->boolean()
                    ->getStateUsing(fn ($record) => $record->turno_activo !== null),
            ])
            ->filters([
                TernaryFilter::make('activo'),
                
                Tables\Filters\Filter::make('carnet_proximo_caducar')
                    ->label('Carnet próximo a caducar')
                    ->query(fn (Builder $query): Builder => 
                        $query->whereNotNull('carnet_caducidad')
                              ->whereDate('carnet_caducidad', '<=', now()->addDays(30))
                    ),
                    
                Tables\Filters\Filter::make('con_turno_activo')
                    ->label('Con turno activo')
                    ->query(fn (Builder $query): Builder => 
                        $query->whereHas('turnos', fn ($q) => $q->whereNull('fin_turno'))
                    ),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('nombre');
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
            'index' => Pages\ListConductors::route('/'),
            'create' => Pages\CreateConductor::route('/create'),
            'edit' => Pages\EditConductor::route('/{record}/edit'),
        ];
    }
}
