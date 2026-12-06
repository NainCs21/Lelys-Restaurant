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
        return $this->belongsToMany(Dish::class)->withPivot('price', 'price_label');
    }

    public function menuByCategory(): Collection
    {
        return $this->dishes()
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