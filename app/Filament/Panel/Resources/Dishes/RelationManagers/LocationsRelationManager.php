<?php

namespace App\Filament\Panel\Resources\Dishes\RelationManagers;

use App\Models\Location;
use Filament\Actions\Action;
use Filament\Actions\AttachAction;
use Filament\Actions\DetachAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class LocationsRelationManager extends RelationManager
{
    protected static string $relationship = 'locations';

    protected static ?string $title = 'Precios y disponibilidad por localidad';

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                TextColumn::make('name')
                    ->label('Localidad'),
                IconColumn::make('pivot.is_available')
                    ->label('Disponible')
                    ->boolean(),
                TextColumn::make('pivot.price')
                    ->label('Precio')
                    ->formatStateUsing(fn ($state) => $state !== null && $state !== '' ? 'L '.number_format((float) $state, 2) : 'Sin monto'),
                TextColumn::make('pivot.price_label')
                    ->label('Etiqueta')
                    ->placeholder('Sin etiqueta'),
            ])
            ->headerActions([
                AttachAction::make()
                    ->label('Agregar a una localidad')
                    ->preloadRecordSelect()
                    ->schema(fn (AttachAction $action): array => [
                        $action->getRecordSelect(),
                        TextInput::make('price')
                            ->label('Precio')
                            ->numeric()
                            ->minValue(0)
                            ->prefix('L')
                            ->helperText('Déjalo vacío si el plato no tiene un monto fijo.'),
                        TextInput::make('price_label')
                            ->label('Etiqueta')
                            ->maxLength(255)
                            ->helperText('Por ejemplo: Precio según tamaño. Déjalo vacío si el plato es solo informativo.'),
                        Toggle::make('is_available')
                            ->label('Disponible en esta localidad')
                            ->default(true),
                    ]),
            ])
            ->recordActions([
                Action::make('toggleAvailability')
                    ->label(fn (Location $record): string => $record->pivot->is_available ? 'Deshabilitar' : 'Habilitar')
                    ->icon(fn (Location $record): string => $record->pivot->is_available ? 'heroicon-o-eye-slash' : 'heroicon-o-eye')
                    ->color(fn (Location $record): string => $record->pivot->is_available ? 'danger' : 'success')
                    ->action(function (Location $record, RelationManager $livewire): void {
                        $livewire->getOwnerRecord()->locations()->updateExistingPivot($record->getKey(), [
                            'is_available' => ! $record->pivot->is_available,
                        ]);
                    }),
                EditAction::make()
                    ->fillForm(fn (Location $record): array => [
                        'price' => $record->pivot->price,
                        'price_label' => $record->pivot->price_label,
                        'is_available' => (bool) $record->pivot->is_available,
                    ])
                    ->schema([
                        TextInput::make('price')
                            ->label('Precio')
                            ->numeric()
                            ->minValue(0)
                            ->prefix('L')
                            ->helperText('Déjalo vacío si el plato no tiene un monto fijo.'),
                        TextInput::make('price_label')
                            ->label('Etiqueta')
                            ->maxLength(255)
                            ->helperText('Por ejemplo: Precio según tamaño. Déjalo vacío si el plato es solo informativo.'),
                        Toggle::make('is_available')
                            ->label('Disponible en esta localidad'),
                    ])
                    ->using(function (Location $record, array $data, RelationManager $livewire): Location {
                        $livewire->getOwnerRecord()->locations()->updateExistingPivot($record->getKey(), [
                            'price' => $data['price'] ?? null,
                            'price_label' => filled($data['price_label'] ?? null) ? $data['price_label'] : null,
                            'is_available' => (bool) ($data['is_available'] ?? false),
                        ]);

                        return $record;
                    }),
                DetachAction::make()
                    ->label('Quitar de la localidad'),
            ]);
    }
}