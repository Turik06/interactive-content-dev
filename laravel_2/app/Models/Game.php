<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Game extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'developer_id',
        'title',
        'slug',
        'description',
        'price',
        'release_year',
        'rating',
        'is_published',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'release_year' => 'integer',
        'rating' => 'float',
        'is_published' => 'boolean',
    ];

    // связь с разработчиком
    public function developer(): BelongsTo
    {
        return $this->belongsTo(Developer::class);
    }

    // многие ко многим с жанрами
    public function genres(): BelongsToMany
    {
        return $this->belongsToMany(Genre::class, 'game_genre');
    }

    // полиморфные комментарии к игре
    public function comments(): MorphMany
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    // скоп только опубликованных игр
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    // скоп фильтра по жанру
    public function scopeByGenre(Builder $query, int $genreId): Builder
    {
        return $query->whereHas('genres', function ($q) use ($genreId) {
            $q->where('genres.id', $genreId);
        });
    }

    // скоп поиска по названию
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (blank($term)) {
            return $query;
        }

        return $query->where('title', 'like', '%' . $term . '%');
    }

    // скоп высокого рейтинга
    public function scopeMinRating(Builder $query, float $min = 4.5): Builder
    {
        return $query->where('rating', '>=', $min);
    }

    // свежие сверху
    public function scopeRecent(Builder $query): Builder
    {
        return $query->latest();
    }

    public function getFormattedPriceAttribute(): string
    {
        if ((float)$this->price <= 0) {
            return 'Бесплатно';
        }

        return number_format((float)$this->price, 0, '', ' ') . ' ₽';
    }

    public function getStatusLabelAttribute(): string
    {
        return $this->is_published ? 'Опубликована' : 'Черновик';
    }
}
