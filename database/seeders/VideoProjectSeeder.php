<?php

namespace Database\Seeders;

use App\Models\VideoLesson;
use App\Models\VideoProject;
use Illuminate\Database\Seeder;

class VideoProjectSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            [
                'slug' => 'advanced-video-editing',
                'title' => 'Advanced Video Editing Techniques',
                'description' => 'Master professional video editing with cutting-edge tools and techniques for stunning visual content.',
                'videos_count' => 10,
                'color_class' => 'from-purple-400 to-purple-600',
            ],
            [
                'slug' => 'motion-graphics',
                'title' => 'Motion Graphics & Animation',
                'description' => 'Create dynamic motion graphics and smooth animations to bring your videos to life with professional results.',
                'videos_count' => 8,
                'color_class' => 'from-blue-400 to-blue-600',
            ],
            [
                'slug' => 'color-grading',
                'title' => 'Color Grading Masterclass',
                'description' => 'Transform your footage with professional color grading techniques and create a consistent visual style.',
                'videos_count' => 10,
                'color_class' => 'from-pink-400 to-pink-600',
            ],
            [
                'slug' => 'audio-design',
                'title' => 'Audio Design & Mixing',
                'description' => 'Perfect your audio with professional mixing, sound design, and music synchronization techniques.',
                'videos_count' => 6,
                'color_class' => 'from-orange-400 to-orange-600',
            ],
            [
                'slug' => 'special-effects',
                'title' => 'Special Effects & Compositing',
                'description' => 'Add wow factor with visual effects, compositing techniques, and green screen magic for professional videos.',
                'videos_count' => 12,
                'color_class' => 'from-teal-400 to-teal-600',
            ],
            [
                'slug' => 'editing-workflow',
                'title' => 'Editing Workflow & Efficiency',
                'description' => 'Master professional editing workflows and techniques to edit faster while maintaining quality standards.',
                'videos_count' => 10,
                'color_class' => 'from-indigo-400 to-indigo-600',
            ],
        ];

        foreach ($projects as $projectData) {
            $project = VideoProject::updateOrCreate(
                ['slug' => $projectData['slug']],
                $projectData + ['status' => 'active']
            );

            $this->seedLessons($project);
        }
    }

    private function seedLessons(VideoProject $project): void
    {
        for ($i = 1; $i <= (int) $project->videos_count; $i++) {
            VideoLesson::updateOrCreate(
                ['video_project_id' => $project->id, 'lesson_number' => $i],
                [
                    'title' => "Lesson {$i}: {$project->title} Part {$i}",
                    'duration_minutes' => random_int(10, 45),
                ]
            );
        }
    }
}

