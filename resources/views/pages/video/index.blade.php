<x-layout>
    <div class="space-y-6">
        <!-- Header with Create Button -->
        <div class="flex items-center justify-between">
            <h1 class="text-3xl font-bold text-slate-900">Video Editing</h1>
            <button data-modal-open="create-quest-modal" class="inline-flex items-center gap-2 rounded-lg bg-emerald-600 px-6 py-3 text-sm font-semibold text-white hover:bg-emerald-700 transition-colors">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 5V19" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    <path d="M5 12H19" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
                Create Quest Project
            </button>
        </div>

        <!-- Quest Cards Grid -->
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
            @forelse(($projects ?? []) as $project)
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
                <div class="relative bg-white rounded-lg shadow-sm border border-slate-200 overflow-hidden hover:shadow-md transition-shadow hover:border-emerald-300 group">
                    <a href="/video-editing/{{ $project->slug }}" class="block cursor-pointer">
                        <!-- Image Section (1/3) -->
                        <div class="h-32 relative overflow-hidden">
                            @if($project->image_path)
                                <div class="absolute inset-0 bg-center bg-cover" style="background-image: url('{{ asset('storage/'.$project->image_path) }}');"></div>
                                <div class="absolute inset-0 bg-gradient-to-b from-black/10 via-transparent to-black/25"></div>
                            @else
                                <div class="absolute inset-0 bg-gradient-to-br {{ $fallbackColor }}"></div>
                                <svg class="absolute inset-0 h-full w-full object-cover" viewBox="0 0 400 300" preserveAspectRatio="xMidYMid slice">
                                    <rect width="400" height="300" fill="rgba(255,255,255,0.06)"/>
                                    <circle cx="200" cy="150" r="80" fill="rgba(255,255,255,0.08)"/>
                                </svg>
                            @endif
                        </div>

                        <!-- Content Section (2/3) -->
                        <div class="p-4 space-y-3">
                            <h3 class="font-semibold text-slate-900 line-clamp-2">{{ $project->title }}</h3>
                            <p class="text-sm text-slate-600 line-clamp-2">{{ $project->description }}</p>
                            <div class="flex items-center gap-2 text-xs font-medium text-emerald-600">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                                </svg>
                                <span>{{ $project->videos_count }} Videos</span>
                            </div>
                        </div>
                    </a>

                    <button
                        type="button"
                        data-modal-open="edit-project-{{ $project->id }}"
                        class="absolute right-3 top-3 inline-flex h-9 w-9 items-center justify-center rounded-full bg-white/90 text-slate-700 shadow-sm ring-1 ring-slate-200 backdrop-blur hover:bg-white"
                        aria-label="Edit project"
                        title="Edit"
                    >
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 20H21" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                            <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                </div>

                <x-modal id="edit-project-{{ $project->id }}" title="Edit Project">
                    <form method="POST" action="/video-editing/{{ $project->slug }}" enctype="multipart/form-data" class="space-y-5">
                        @csrf
                        @method('PUT')

                        <div>
                            <label for="title-{{ $project->id }}" class="block text-sm font-medium text-slate-900">Project Name</label>
                            <input
                                type="text"
                                id="title-{{ $project->id }}"
                                name="title"
                                value="{{ $project->title }}"
                                class="mt-2 w-full rounded-lg border border-slate-300 px-4 py-2 text-sm text-slate-900 placeholder-slate-500 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                                required
                            />
                        </div>

                        <div>
                            <label for="description-{{ $project->id }}" class="block text-sm font-medium text-slate-900">Description</label>
                            <textarea
                                id="description-{{ $project->id }}"
                                name="description"
                                rows="3"
                                class="mt-2 w-full rounded-lg border border-slate-300 px-4 py-2 text-sm text-slate-900 placeholder-slate-500 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                            >{{ $project->description }}</textarea>
                        </div>

                        <div>
                            <label for="videos-count-{{ $project->id }}" class="block text-sm font-medium text-slate-900">Number of Videos</label>
                            <input
                                type="number"
                                id="videos-count-{{ $project->id }}"
                                name="videos_count"
                                min="1"
                                max="100"
                                value="{{ $project->videos_count }}"
                                class="mt-2 w-full rounded-lg border border-slate-300 px-4 py-2 text-sm text-slate-900 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                                required
                            />
                        </div>

                        <div>
                            <label for="image-{{ $project->id }}" class="block text-sm font-medium text-slate-900">Cover Image</label>
                            <input
                                type="file"
                                id="image-{{ $project->id }}"
                                name="image"
                                accept="image/*"
                                class="mt-2 w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm text-slate-900 file:mr-4 file:rounded-lg file:border-0 file:bg-slate-900 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-slate-800"
                            />
                            <p class="mt-2 text-xs text-slate-500">Upload baru untuk mengganti cover. PNG/JPG/WebP.</p>
                        </div>

                        <div class="flex flex-wrap items-center justify-end gap-3 border-t border-slate-200 pt-5">
                            <button
                                type="button"
                                data-modal-open="confirm-delete-project-{{ $project->id }}"
                                data-modal-close-target="edit-project-{{ $project->id }}"
                                class="rounded-lg border border-rose-200 bg-rose-50 px-5 py-2 text-sm font-medium text-rose-700 hover:bg-rose-100"
                            >
                                Hapus
                            </button>
                            <button
                                type="button"
                                data-modal-close="edit-project-{{ $project->id }}"
                                class="rounded-lg border border-slate-300 px-5 py-2 text-sm font-medium text-slate-900 hover:bg-slate-50"
                            >
                                Cancel
                            </button>
                            <button
                                type="submit"
                                class="rounded-lg bg-emerald-600 px-5 py-2 text-sm font-medium text-white hover:bg-emerald-700"
                            >
                                Save
                            </button>
                        </div>
                    </form>
                </x-modal>

                <x-modal id="confirm-delete-project-{{ $project->id }}" title="Konfirmasi Hapus">
                    <div class="space-y-4">
                        <p class="text-sm text-slate-700">
                            Yakin ingin menghapus project <span class="font-semibold text-slate-900">{{ $project->title }}</span>?
                            Semua lesson di dalamnya juga akan terhapus.
                        </p>

                        <div class="flex flex-wrap items-center justify-end gap-3 border-t border-slate-200 pt-5">
                            <button
                                type="button"
                                data-modal-close="confirm-delete-project-{{ $project->id }}"
                                class="rounded-lg border border-slate-300 px-5 py-2 text-sm font-medium text-slate-900 hover:bg-slate-50"
                            >
                                Batal
                            </button>

                            <form method="POST" action="/video-editing/{{ $project->slug }}">
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    class="rounded-lg bg-rose-600 px-5 py-2 text-sm font-medium text-white hover:bg-rose-700"
                                >
                                    Ya, Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </x-modal>
            @empty
                <div class="col-span-full bg-white rounded-lg shadow-sm border border-slate-200 p-6">
                    <p class="font-semibold text-slate-900">Belum ada project video</p>
                    <p class="mt-2 text-sm text-slate-600">Jalankan `php artisan db:seed` untuk menambahkan data awal.</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Create Quest Project Modal -->
    <x-modal id="create-quest-modal" title="Create New Quest Project">
        <form method="POST" action="/video-editing" enctype="multipart/form-data" class="space-y-5">
            @csrf
            <!-- Project Name -->
            <div>
                <label for="project-name" class="block text-sm font-medium text-slate-900">Project Name</label>
                <input
                    type="text"
                    id="project-name"
                    name="title"
                    placeholder="Enter project name"
                    class="mt-2 w-full rounded-lg border border-slate-300 px-4 py-2 text-sm text-slate-900 placeholder-slate-500 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                />
            </div>

            <!-- Description -->
            <div>
                <label for="project-description" class="block text-sm font-medium text-slate-900">Description</label>
                <textarea
                    id="project-description"
                    name="description"
                    rows="3"
                    placeholder="Enter project description"
                    class="mt-2 w-full rounded-lg border border-slate-300 px-4 py-2 text-sm text-slate-900 placeholder-slate-500 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                ></textarea>
            </div>

            <!-- Number of Videos -->
            <div>
                <label for="video-count" class="block text-sm font-medium text-slate-900">Number of Videos</label>
                <input
                    type="number"
                    id="video-count"
                    name="videos_count"
                    min="1"
                    max="100"
                    value="10"
                    class="mt-2 w-full rounded-lg border border-slate-300 px-4 py-2 text-sm text-slate-900 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                />
            </div>

            <!-- Upload Image -->
            <div>
                <label for="project-image" class="block text-sm font-medium text-slate-900">Cover Image</label>
                <input
                    type="file"
                    id="project-image"
                    name="image"
                    accept="image/*"
                    class="mt-2 w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm text-slate-900 file:mr-4 file:rounded-lg file:border-0 file:bg-slate-900 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-slate-800"
                />
                <p class="mt-2 text-xs text-slate-500">Optional. PNG/JPG/WebP.</p>
            </div>

            <!-- Action Buttons -->
            <div class="flex gap-3 justify-end border-t border-slate-200 pt-5">
                <button
                    type="button"
                    data-modal-close="create-quest-modal"
                    class="rounded-lg border border-slate-300 px-6 py-2 text-sm font-medium text-slate-900 hover:bg-slate-50 transition-colors"
                >
                    Cancel
                </button>
                <button
                    type="submit"
                    class="rounded-lg bg-emerald-600 px-6 py-2 text-sm font-medium text-white hover:bg-emerald-700 transition-colors"
                >
                    Create Project
                </button>
            </div>
        </form>
    </x-modal>
</x-layout>
