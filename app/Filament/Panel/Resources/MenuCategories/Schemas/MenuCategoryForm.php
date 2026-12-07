<?php

namespace App\Filament\Panel\Resources\MenuCategories\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class MenuCategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nombre de la categoría')
                    ->required()
                    ->maxLength(255),
                TextInput::make('sort_order')
                    ->label('Orden en el menú')
                    ->helperText('Los números menores aparecen primero.')
                    ->required()
                    ->numeric()
                    ->minValue(0)
                    ->default(0),
            ]);
    }
}