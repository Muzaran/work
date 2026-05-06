<x-layout>
    <div class="space-y-6">
        <!-- Header with Back Button -->
        <div class="flex items-center gap-4">
            <a href="/video-editing" class="inline-flex items-center gap-2 text-emerald-600 hover:text-emerald-700 font-medium">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M19 12H5M12 19l-7-7 7-7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                Back to Projects
            </a>
        </div>

        <!-- Project Header -->
        <div class="bg-white rounded-lg shadow-sm border border-slate-200 overflow-hidden">
            <!-- Hero Image -->
            <div class="h-64 relative overflow-hidden">
                @if($project->image_path)
                    <div class="absolute inset-0 bg-center bg-cover" style="background-image: url('{{ asset('storage/'.$project->image_path) }}');"></div>
                    <div class="absolute inset-0 bg-gradient-to-b from-black/10 via-transparent to-black/35"></div>
                @else
                    @php
                        $fallbackColors = [
                            'from-purple-400 to-purple-600',
                            'from-blue-400 to-blue-600',
                            'from-pink-400 to-pink-600',
                            'from-orange-400 to-orange-600',
                            'from-teal-400 to-teal-600',
                            'from-indigo-400 to-indigo-600',
                        ];
                        $fallbackColor = $project->color_class ?: $fallbackColors[abs(crc32($project->slug ?? (string) $project->id)) % count($fallbackColors)];
                    @endphp
                    <div class="absolute inset-0 bg-gradient-to-br {{ $fallbackColor }}"></div>
                    <svg class="absolute inset-0 h-full w-full object-cover" viewBox="0 0 800 600" preserveAspectRatio="xMidYMid slice">
                        <defs>
                            <linearGradient id="heroGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" style="stop-color:rgba(255,255,255,0.1);stop-opacity:1" />
                                <stop offset="100%" style="stop-color:rgba(0,0,0,0.1);stop-opacity:1" />
                            </linearGradient>
                        </defs>
                        <rect width="800" height="600" fill="url(#heroGrad)"/>
                        <circle cx="400" cy="300" r="150" fill="rgba(255,255,255,0.05)"/>
                    </svg>
                @endif
            </div>

            <!-- Project Info -->
            <div class="p-8 space-y-4">
                <h1 class="text-4xl font-bold text-slate-900">{{ $project->title }}</h1>
                <p class="text-lg text-slate-600">{{ $project->description }}</p>
                <div class="flex items-center gap-6 pt-4">
                    <div class="flex items-center gap-2">
                        <svg class="h-5 w-5 text-emerald-600" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                        </svg>
                        <span class="text-slate-700 font-medium">{{ $project->videos_count }} Videos</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="h-3 w-3 rounded-full bg-emerald-600"></div>
                        <span class="text-slate-700 font-medium">Active</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Content Sections -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Course Overview -->
                <div class="bg-white rounded-lg shadow-sm border border-slate-200 p-6 space-y-4">
                    <h2 class="text-2xl font-bold text-slate-900">Course Overview</h2>
                    <p class="text-slate-600 leading-relaxed">
                        This comprehensive course covers everything you need to know about {{ $project->title }}. 
                        Through {{ $project->videos_count }} carefully structured videos, you'll learn professional techniques 
                        and best practices from industry experts.
                    </p>
                </div>

                <!-- Videos List -->
                <div class="bg-white rounded-lg shadow-sm border border-slate-200 p-6 space-y-4">
                    <h2 class="text-2xl font-bold text-slate-900">Course Videos</h2>
                    <div class="space-y-3">
                        @foreach(($project->lessons ?? []) as $lesson)
                            <div class="flex items-center gap-4 p-4 rounded-lg border border-slate-200 hover:bg-slate-50 cursor-pointer transition-colors">
                                <div class="flex items-center justify-center h-12 w-12 rounded-lg bg-slate-100">
                                    <span class="text-sm font-semibold text-slate-600">{{ $lesson->lesson_number }}</span>
                                </div>
                                <div class="flex-1">
                                    <h3 class="font-semibold text-slate-900">{{ $lesson->title }}</h3>
                                    <p class="text-sm text-slate-600">Duration: {{ $lesson->duration_minutes ? $lesson->duration_minutes.' minutes' : 'TBA' }}</p>
                                </div>
                                <svg class="h-5 w-5 text-slate-400" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M9 6L15 12L9 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Progress Card -->
                <div class="bg-white rounded-lg shadow-sm border border-slate-200 p-6 space-y-4">
                    <h3 class="font-bold text-slate-900">Your Progress</h3>
                    <div class="space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-slate-600">Completed</span>
                            <span class="text-sm font-medium text-slate-900">0%</span>
                        </div>
                        <div class="h-2 bg-slate-200 rounded-full overflow-hidden">
                            <div class="h-full bg-emerald-600" style="width: 0%"></div>
                        </div>
                    </div>
                </div>

                <!-- Start Button -->
                <button class="w-full inline-flex items-center justify-center gap-2 rounded-lg bg-emerald-600 px-6 py-3 text-sm font-semibold text-white hover:bg-emerald-700 transition-colors">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M8 5v14l11-7z"/>
                    </svg>
                    Start Learning
                </button>

                <!-- Project Stats -->
                <div class="bg-white rounded-lg shadow-sm border border-slate-200 p-6 space-y-4">
                    <h3 class="font-bold text-slate-900">Project Stats</h3>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-slate-600">Total Videos</span>
                            <span class="text-sm font-medium text-slate-900">{{ $project->videos_count }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-slate-600">Difficulty</span>
                            <span class="text-sm font-medium text-slate-900">Advanced</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-slate-600">Status</span>
                            <span class="inline-flex rounded-full bg-emerald-100 px-3 py-1 text-xs font-medium text-emerald-900">Active</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout>
