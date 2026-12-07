<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Collection;

class Location extends Model
{
    protected $fillable = [
        'name', 'slug', 'description', 'address',
        'maps_embed_url', 'maps_url', 'is_reference',
    ];

    protected function casts(): array
    {
        return ['is_reference' => 'boolean'];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function dishes(): BelongsToMany
    {
        return $this->belongsToMany(Dish::class)->withPivot('price', 'price_label', 'is_available');
    }

    public function menuCategories(): BelongsToMany
    {
        return $this->belongsToMany(MenuCategory::class, 'menu_category_location')->withPivot('is_available');
    }

    /**
     * Platos que el administrador tiene habilitados en esta localidad:
     * el plato debe estar habilitado y su categoria tambien.
     */
    public function availableDishes(): BelongsToMany
    {
        $hiddenCategories = $this->menuCategories()
            ->wherePivot('is_available', false)
            ->pluck('menu_categories.id');

        return $this->dishes()
            ->wherePivot('is_available', true)
            ->whereNotIn('dishes.menu_category_id', $hiddenCategories);
    }

    public function menuByCategory(): Collection
    {
        return $this->availableDishes()
            ->with('category')
            ->orderBy('dishes.id')
            ->get()
            ->sortBy(fn ($dish) => $dish->category->sort_order)
            ->groupBy(fn ($dish) => $dish->category->name);
    }

    public function whatsappUrl(string $message): string
    {
        $number = config("lelys.locations.{$this->slug}.whatsapp");

        return 'https://wa.me/'.$number.'?text='.rawurlencode($message);
    }
}