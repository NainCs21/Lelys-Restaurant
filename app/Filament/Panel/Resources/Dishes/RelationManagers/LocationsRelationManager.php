<?php

namespace App\Filament\Panel\Resources\Dishes\RelationManagers;

use App\Models\Location;
use Filament\Actions\AttachAction;
use Filament\Actions\DetachAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class LocationsRelationManager extends RelationManager
{
    protected static string $relationship = 'locations';

    protected static ?string $title = 'Precios por localidad';

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                TextColumn::make('name')
                    ->label('Localidad'),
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
                    ]),
            ])
            ->recordActions([
                EditAction::make()
                    ->fillForm(fn (Location $record): array => [
                        'price' => $record->pivot->price,
                        'price_label' => $record->pivot->price_label,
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
                    ])
                    ->using(function (Location $record, array $data, RelationManager $livewire): Location {
                        $livewire->getOwnerRecord()->locations()->updateExistingPivot($record->getKey(), [
                            'price' => $data['price'] ?? null,
                            'price_label' => filled($data['price_label'] ?? null) ? $data['price_label'] : null,
                        ]);

                        return $record;
                    }),
                DetachAction::make()
                    ->label('Quitar de la localidad'),
            ]);
    }
}