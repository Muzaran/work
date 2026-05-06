<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Quest extends Model
{
    protected $fillable = [
        'type',
        'title',
        'description',
        'status',
        'progress_percent',
        'due_at',
    ];

    protected $casts = [
        'progress_percent' => 'integer',
        'due_at' => 'date',
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }
}

