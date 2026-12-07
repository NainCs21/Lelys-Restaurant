<?php

namespace App\Filament\Panel\Resources\MenuCategories\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MenuCategoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->columns([
                TextColumn::make('sort_order')
                    ->label('Orden')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('name')
                    ->label('Categoría')
                    ->searchable(),
                TextColumn::make('dishes_count')
                    ->label('Platos')
                    ->counts('dishes')
                    ->sortable(),
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }
}