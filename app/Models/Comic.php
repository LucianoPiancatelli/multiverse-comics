<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Comic extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'universe',
        'series',
        'writer',
        'artist',
        'description',
        'price',
        'stock',
        'release_date',
        'cover_image',
        'is_featured',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'release_date' => 'date',
        'is_featured' => 'boolean',
    ];

    protected $appends = [
        'cover_image_url',
    ];

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getFormattedPriceAttribute(): string
    {
        // Argentine format, no cents: $13.500
        return '$' . number_format((float) $this->price, 0, ',', '.');
    }

    public function getCoverImageUrlAttribute(): string
    {
        $path = $this->cover_image;

        if (! $path) {
            return '/images/cover-fallback.svg';
        }

        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        return '/' . ltrim($path, '/');
    }
}
