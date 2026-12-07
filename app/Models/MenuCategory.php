<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MenuCategory extends Model
{
    protected $fillable = ['name', 'sort_order'];

    public function dishes(): HasMany
    {
        return $this->hasMany(Dish::class);
    }

    public function locations(): BelongsToMany
    {
        return $this->belongsToMany(Location::class, 'menu_category_location')->withPivot('is_available');
    }
}