<?php

namespace App\Filament\Panel\Resources\Dishes\Tables;

use App\Models\Dish;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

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
                    ->label('Precios por localidad')
                    ->state(fn (Dish $record): array => $record->locations
                        ->map(function ($location) {
                            $price = $location->pivot->price;
                            $text = $price !== null
                                ? 'L '.number_format($price, 2)
                                : ($location->pivot->price_label ?: 'Sin precio');

                            return $location->name.': '.$text;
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
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}