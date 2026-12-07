<?php

namespace App\Filament\Panel\Resources\Dishes\Pages;

use App\Filament\Panel\Resources\Dishes\DishResource;
use Filament\Resources\Pages\CreateRecord;

class CreateDish extends CreateRecord
{
    protected static string $resource = DishResource::class;
}