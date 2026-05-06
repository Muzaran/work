<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VideoLesson extends Model
{
    protected $fillable = [
        'video_project_id',
        'lesson_number',
        'title',
        'duration_minutes',
    ];

    protected $casts = [
        'lesson_number' => 'integer',
        'duration_minutes' => 'integer',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(VideoProject::class, 'video_project_id');
    }
}

