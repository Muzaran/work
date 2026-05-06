<?php

namespace Database\Seeders;

use App\Models\Quest;
use Illuminate\Database\Seeder;

class QuestSeeder extends Seeder
{
    public function run(): void
    {
        // 3 quest yang tampil di dashboard.blade.php
        Quest::updateOrCreate(
            ['type' => 'video', 'title' => 'Video Quest: Pembuatan Konten Edukasi'],
            [
                'description' => 'Buat video tutorial tentang penggunaan platform Mozart Space untuk tim baru. Target penyelesaian: 3 hari lagi.',
                'status' => 'active',
                'progress_percent' => null,
                'due_at' => now()->addDays(3)->toDateString(),
            ]
        );

        Quest::updateOrCreate(
            ['type' => 'web', 'title' => 'Web Quest: Optimasi Dashboard'],
            [
                'description' => 'Perbaiki performa loading dashboard dan tambahkan fitur filter untuk data quest. Progress: 75% selesai.',
                'status' => 'active',
                'progress_percent' => 75,
                'due_at' => null,
            ]
        );

        Quest::updateOrCreate(
            ['type' => 'clear', 'title' => 'Clear Quest: Cleanup Database'],
            [
                'description' => 'Hapus data lama dan optimalkan struktur database untuk performa yang lebih baik. Deadline: hari ini.',
                'status' => 'active',
                'progress_percent' => null,
                'due_at' => now()->toDateString(),
            ]
        );

        // Lengkapi total count seperti ringkasan dashboard: Video=12, Web=8, Clear=24
        $this->seedToCount('video', 12);
        $this->seedToCount('web', 8);
        $this->seedToCount('clear', 24);
    }

    private function seedToCount(string $type, int $targetCount): void
    {
        $currentCount = Quest::where('type', $type)->count();
        if ($currentCount >= $targetCount) {
            return;
        }

        for ($i = $currentCount + 1; $i <= $targetCount; $i++) {
            Quest::create([
                'type' => $type,
                'title' => strtoupper($type) . " Quest #{$i}",
                'description' => 'Auto-generated seed data untuk melengkapi ringkasan dashboard.',
                'status' => 'active',
                'progress_percent' => null,
                'due_at' => null,
            ]);
        }
    }
}

