<?php

namespace App\Filament\Panel\Resources\MenuCategories\Pages;

use App\Filament\Panel\Resources\MenuCategories\MenuCategoryResource;
use Filament\Resources\Pages\CreateRecord;

class CreateMenuCategory extends CreateRecord
{
    protected static string $resource = MenuCategoryResource::class;
}