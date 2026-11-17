<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Developer extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'country',
        'founded_year',
        'description',
    ];

    protected $casts = [
        'founded_year' => 'integer',
    ];

    public function games(): HasMany
    {
        return $this->hasMany(Game::class);
    }

    public function comments(): MorphMany
    {
        return $this->morphMany(Comment::class, 'commentable');
    }
}
