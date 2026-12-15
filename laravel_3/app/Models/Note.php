<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Note extends Model
{
    protected $fillable = ['request_id', 'title', 'text', 'category', 'priority', 'pinned'];

    protected $hidden = ['request_id'];

    protected $casts = ['pinned' => 'boolean'];
}
