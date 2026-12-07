<?php

namespace App\Filament\Panel\Resources\MenuCategories\Tables;

use App\Models\Location;
use App\Models\MenuCategory;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Toggle;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class MenuCategoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with('locations'))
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
                TextColumn::make('availability')
                    ->label('Disponibilidad por localidad')
                    ->state(function (MenuCategory $record): array {
                        static $locations = null;
                        $locations ??= Location::orderBy('id')->get();

                        $disabled = $record->locations
                            ->filter(fn ($location) => ! $location->pivot->is_available)
                            ->pluck('id');

                        return $locations
                            ->map(fn ($location) => $location->name.': '.($disabled->contains($location->id) ? 'Deshabilitada' : 'Disponible'))
                            ->all();
                    })
                    ->listWithLineBreaks(),
            ])
            ->recordActions([
                Action::make('availability')
                    ->label('Disponibilidad')
                    ->icon('heroicon-o-eye')
                    ->modalHeading('Disponibilidad de la categoría por localidad')
                    ->modalDescription('Si deshabilitas una categoría en una localidad, todos sus platos dejan de mostrarse y de poder pedirse allí. En las demás localidades no cambia nada.')
                    ->fillForm(function (MenuCategory $record): array {
                        $disabled = $record->locations
                            ->filter(fn ($location) => ! $location->pivot->is_available)
                            ->pluck('id');

                        return Location::orderBy('id')->get()
                            ->mapWithKeys(fn ($location) => ['location_'.$location->id => ! $disabled->contains($location->id)])
                            ->all();
                    })
                    ->schema(fn (): array => Location::orderBy('id')->get()
                        ->map(fn ($location) => Toggle::make('location_'.$location->id)->label($location->name))
                        ->all())
                    ->action(function (MenuCategory $record, array $data): void {
                        foreach (Location::orderBy('id')->get() as $location) {
                            $record->locations()->syncWithoutDetaching([
                                $location->id => ['is_available' => (bool) ($data['location_'.$location->id] ?? false)],
                            ]);
                        }
                    }),
                EditAction::make(),
            ]);
    }
}