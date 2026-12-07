<?php

namespace App\Filament\Panel\Resources\Dishes\Tables;

use App\Models\Dish;
use App\Models\Location;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class DishesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['category', 'locations']))
            ->defaultSort('menu_category_id')
            ->columns([
                TextColumn::make('category.name')
                    ->label('Categoría')
                    ->sortable(),
                TextColumn::make('name')
                    ->label('Plato')
                    ->searchable(),
                TextColumn::make('prices')
                    ->label('Precios y disponibilidad por localidad')
                    ->state(fn (Dish $record): array => $record->locations
                        ->map(function ($location) {
                            $price = $location->pivot->price;
                            $text = $price !== null
                                ? 'L '.number_format($price, 2)
                                : ($location->pivot->price_label ?: 'Sin precio');

                            $status = $location->pivot->is_available ? '' : ' (deshabilitado)';

                            return $location->name.': '.$text.$status;
                        })
                        ->all())
                    ->listWithLineBreaks()
                    ->placeholder('Sin localidades'),
            ])
            ->filters([
                SelectFilter::make('menu_category_id')
                    ->label('Categoría')
                    ->relationship('category', 'name'),
                SelectFilter::make('location')
                    ->label('Localidad')
                    ->relationship('locations', 'name'),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('habilitar')
                        ->label('Habilitar en una localidad')
                        ->icon('heroicon-o-eye')
                        ->color('success')
                        ->schema([self::locationSelect()])
                        ->action(fn (Collection $records, array $data) => self::setAvailability($records, (int) $data['location_id'], true))
                        ->deselectRecordsAfterCompletion(),
                    BulkAction::make('deshabilitar')
                        ->label('Deshabilitar en una localidad')
                        ->icon('heroicon-o-eye-slash')
                        ->color('danger')
                        ->schema([self::locationSelect()])
                        ->action(fn (Collection $records, array $data) => self::setAvailability($records, (int) $data['location_id'], false))
                        ->deselectRecordsAfterCompletion(),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    private static function locationSelect(): Select
    {
        return Select::make('location_id')
            ->label('Localidad')
            ->options(fn () => Location::orderBy('id')->pluck('name', 'id'))
            ->required();
    }

    private static function setAvailability(Collection $records, int $locationId, bool $available): void
    {
        foreach ($records as $dish) {
            $dish->locations()->updateExistingPivot($locationId, ['is_available' => $available]);
        }
    }
}