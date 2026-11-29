<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Post extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'category',
        'cover_image',
        'excerpt',
        'content',
        'published_at',
        'is_featured',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'is_featured' => 'boolean',
    ];

    protected $appends = [
        'cover_image_url',
    ];

    /** Posts visible on the public site: with a date that has already arrived. */
    public function scopePublished(Builder $query): Builder
    {
        return $query->whereNotNull('published_at')->where('published_at', '<=', now());
    }

    public function isPublished(): bool
    {
        return $this->published_at !== null && $this->published_at->lte(now());
    }

    /** 'published', 'scheduled' (future date) or 'draft' (no date). */
    public function status(): string
    {
        return match (true) {
            $this->published_at === null => 'draft',
            $this->published_at->isFuture() => 'scheduled',
            default => 'published',
        };
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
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
