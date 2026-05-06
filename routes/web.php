<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\Quest;
use App\Models\VideoLesson;
use App\Models\VideoProject;

Route::get('/', function () {
    if (!Schema::hasTable('quests')) {
        return view('dashboard', [
            'questCounts' => ['video' => 12, 'web' => 8, 'clear' => 24],
            'activeQuests' => collect(),
        ]);
    }

    $questCounts = Quest::query()
        ->selectRaw('type, COUNT(*) as total')
        ->groupBy('type')
        ->pluck('total', 'type')
        ->all();

    return view('dashboard', [
        'questCounts' => [
            'video' => (int) ($questCounts['video'] ?? 0),
            'web' => (int) ($questCounts['web'] ?? 0),
            'clear' => (int) ($questCounts['clear'] ?? 0),
        ],
        'activeQuests' => Quest::active()->latest()->take(3)->get(),
    ]);
});

Route::get('/dashboard', function () {
    return redirect('/');
});

Route::get('/video-editing', function () {
    if (!Schema::hasTable('video_projects')) {
        return view('pages.video.index', ['projects' => collect()]);
    }

    return view('pages.video.index', [
        'projects' => VideoProject::query()->where('status', 'active')->orderBy('title')->get(),
    ]);
});

Route::post('/video-editing', function () {
    if (!Schema::hasTable('video_projects')) {
        abort(500, 'Database not ready');
    }

    $data = request()->validate([
        'title' => ['required', 'string', 'max:255'],
        'description' => ['nullable', 'string'],
        'videos_count' => ['required', 'integer', 'min:1', 'max:100'],
        'image' => ['nullable', 'image', 'max:2048'],
    ]);

    $baseSlug = Str::slug($data['title']);
    $slug = $baseSlug;
    $i = 2;
    while (VideoProject::query()->where('slug', $slug)->exists()) {
        $slug = $baseSlug . '-' . $i;
        $i++;
    }

    $imagePath = null;
    if (request()->hasFile('image')) {
        $imagePath = request()->file('image')->store('video-projects', 'public');
    }

    $project = VideoProject::create([
        'slug' => $slug,
        'title' => $data['title'],
        'description' => $data['description'] ?? null,
        'videos_count' => (int) $data['videos_count'],
        'color_class' => 'from-indigo-400 to-indigo-600',
        'image_path' => $imagePath,
        'status' => 'active',
    ]);

    for ($n = 1; $n <= (int) $project->videos_count; $n++) {
        VideoLesson::updateOrCreate(
            ['video_project_id' => $project->id, 'lesson_number' => $n],
            [
                'title' => "Lesson {$n}: {$project->title} Part {$n}",
                'duration_minutes' => random_int(10, 45),
            ]
        );
    }

    return redirect('/video-editing');
});

Route::put('/video-editing/{id}', function (string $id) {
    if (!Schema::hasTable('video_projects')) {
        abort(404, 'Project not found');
    }

    $project = VideoProject::query()->where('slug', $id)->first();
    if (!$project) {
        abort(404, 'Project not found');
    }

    $data = request()->validate([
        'title' => ['required', 'string', 'max:255'],
        'description' => ['nullable', 'string'],
        'videos_count' => ['required', 'integer', 'min:1', 'max:100'],
        'image' => ['nullable', 'image', 'max:2048'],
    ]);

    $oldCount = (int) $project->videos_count;
    $newCount = (int) $data['videos_count'];

    $project->fill([
        'title' => $data['title'],
        'description' => $data['description'] ?? null,
        'videos_count' => $newCount,
    ]);

    if (request()->hasFile('image')) {
        if ($project->image_path) {
            Storage::disk('public')->delete($project->image_path);
        }
        $project->image_path = request()->file('image')->store('video-projects', 'public');
    }

    $project->save();

    if (Schema::hasTable('video_lessons')) {
        if ($newCount > $oldCount) {
            for ($i = $oldCount + 1; $i <= $newCount; $i++) {
                VideoLesson::updateOrCreate(
                    ['video_project_id' => $project->id, 'lesson_number' => $i],
                    [
                        'title' => "Lesson {$i}: {$project->title} Part {$i}",
                        'duration_minutes' => random_int(10, 45),
                    ]
                );
            }
        } elseif ($newCount < $oldCount) {
            VideoLesson::query()
                ->where('video_project_id', $project->id)
                ->where('lesson_number', '>', $newCount)
                ->delete();
        }

        if ($project->wasChanged('title')) {
            for ($n = 1; $n <= $newCount; $n++) {
                VideoLesson::query()
                    ->where('video_project_id', $project->id)
                    ->where('lesson_number', $n)
                    ->update(['title' => "Lesson {$n}: {$project->title} Part {$n}"]);
            }
        }
    }

    return redirect('/video-editing/' . $project->slug);
});

Route::delete('/video-editing/{id}', function (string $id) {
    if (!Schema::hasTable('video_projects')) {
        abort(404, 'Project not found');
    }

    $project = VideoProject::query()->where('slug', $id)->first();
    if (!$project) {
        abort(404, 'Project not found');
    }

    if ($project->image_path) {
        Storage::disk('public')->delete($project->image_path);
    }
    $project->delete();

    return redirect('/video-editing');
});

Route::get('/video-editing/{id}', function ($id) {
    if (!Schema::hasTable('video_projects')) {
        abort(404, 'Project not found');
    }

    $project = VideoProject::query()
        ->where('slug', $id)
        ->with('lessons')
        ->first();

    if (!$project) {
        abort(404, 'Project not found');
    }

    return view('pages.video.show', ['project' => $project]);
});

Route::get('/web-programming', function () {
    return view('pages.web-programming.index');
});

Route::get('/finance', function () {
    return view('pages.finance.index');
});

Route::get('/settings', function () {
    return view('pages.settings.index');
});
