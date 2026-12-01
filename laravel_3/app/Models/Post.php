<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Post extends Model
{
    use SoftDeletes;

    public const STATUS_DRAFT = 'draft';
    public const STATUS_PENDING = 'pending';
    public const STATUS_PUBLISHED = 'published';
    public const STATUS_UNPUBLISHED = 'unpublished';

    protected $fillable = [
        'title',
        'slug',
        'description',
        'content',
        'status',
        'scheduled_at',
        'published_at',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'published_at' => 'datetime',
    ];

    // список статусов для форм
    public static function statusOptions(): array
    {
        return [
            self::STATUS_DRAFT => 'Черновик',
            self::STATUS_PENDING => 'Ожидает публикации',
            self::STATUS_PUBLISHED => 'Опубликован',
            self::STATUS_UNPUBLISHED => 'Снят с публикации',
        ];
    }

    public function getStatusLabelAttribute(): string
    {
        return self::statusOptions()[$this->status] ?? $this->status;
    }

    // все комментарии поста
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    // только одобренные комментарии
    public function approvedComments(): HasMany
    {
        return $this->hasMany(Comment::class)->approved()->latest();
    }

    // опубликованные посты
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PUBLISHED);
    }

    // посты в ожидании публикации
    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    // посты, время которых уже наступило
    public function scopeReadyToPublish(Builder $query): Builder
    {
        return $query->pending()
            ->whereNotNull('scheduled_at')
            ->where('scheduled_at', '<=', now());
    }

    // свежие сверху
    public function scopeRecent(Builder $query): Builder
    {
        return $query->orderByDesc('published_at')->latest();
    }

    public function isPublished(): bool
    {
        return $this->status === self::STATUS_PUBLISHED;
    }
}
