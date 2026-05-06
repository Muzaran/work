<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VideoProject extends Model
{
    protected $fillable = [
        'slug',
        'title',
        'description',
        'videos_count',
        'color_class',
        'image_path',
        'status',
    ];

    protected $casts = [
        'videos_count' => 'integer',
    ];

    public function lessons(): HasMany
    {
        return $this->hasMany(VideoLesson::class, 'video_project_id')->orderBy('lesson_number');
    }
}
