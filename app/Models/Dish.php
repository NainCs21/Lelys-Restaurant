<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Dish extends Model
{
    protected $fillable = ['menu_category_id', 'name', 'description'];

    public function category(): BelongsTo
    {
        return $this->belongsTo(MenuCategory::class, 'menu_category_id');
    }

    public function locations(): BelongsToMany
    {
        return $this->belongsToMany(Location::class)->withPivot('price', 'price_label', 'is_available');
    }
}