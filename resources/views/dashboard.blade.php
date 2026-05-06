<x-layout title="Mozart Space | Dashboard">
    <div class="grid gap-6 xl:grid-cols-[1.3fr_0.7fr]">
                        <div class="space-y-6">
                            <div class="rounded-3xl bg-white p-6 shadow-sm border border-slate-200">
                                <div class="flex items-start justify-between gap-4">
                                    <div>
                                        <h3 class="text-lg font-semibold text-slate-900">Workspace Overview</h3>
                                        <p class="mt-2 text-sm text-slate-500">Ringkasan aktivitas dan status proyek terbaru.</p>
                                    </div>
                                    <span class="inline-flex rounded-full bg-emerald-100 px-3 py-1 text-sm font-medium text-emerald-900">Aktif</span>
                                </div>

                                <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                                    <div class="rounded-3xl bg-slate-50 p-4">
                                        <p class="text-sm text-slate-500">Video Quest</p>
                                        <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $questCounts['video'] ?? 12 }}</p>
                                    </div>
                                    <div class="rounded-3xl bg-slate-50 p-4">
                                        <p class="text-sm text-slate-500">Web Quest</p>
                                        <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $questCounts['web'] ?? 8 }}</p>
                                    </div>
                                    <div class="rounded-3xl bg-slate-50 p-4">
                                        <p class="text-sm text-slate-500">Clear Quest</p>
                                        <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $questCounts['clear'] ?? 24 }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="rounded-3xl bg-white p-6 shadow-sm border border-slate-200">
                                <div class="flex items-center justify-between gap-4">
                                    <div>
                                        <h3 class="text-lg font-semibold text-slate-900">Quest aktif</h3>
                                        <p class="mt-2 text-sm text-slate-500">Tugas-tugas yang sedang berlangsung di workspace.</p>
                                    </div>
                                </div>

                                <div class="mt-6 space-y-4">
                                    @forelse(($activeQuests ?? []) as $quest)
                                        <div class="rounded-3xl bg-slate-50 p-4">
                                            <p class="font-medium text-slate-900">{{ $quest->title }}</p>
                                            <p class="mt-2 text-sm text-slate-500">{{ $quest->description }}</p>
                                        </div>
                                    @empty
                                        <div class="rounded-3xl bg-slate-50 p-4">
                                            <p class="font-medium text-slate-900">Belum ada quest aktif</p>
                                            <p class="mt-2 text-sm text-slate-500">Jalankan seeder untuk menambahkan data awal.</p>
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>

                        <aside class="space-y-6">
                            <div class="rounded-3xl bg-white p-6 shadow-sm border border-slate-200">
                                <h3 class="text-lg font-semibold text-slate-900">Workspace Status</h3>
                                <div class="mt-5 space-y-4">
                                    <div class="rounded-3xl bg-slate-50 p-4">
                                        <p class="text-sm text-slate-500">Storage Used</p>
                                        <div class="mt-3 h-3 overflow-hidden rounded-full bg-slate-200">
                                            <div class="h-full w-2/3 rounded-full bg-slate-900"></div>
                                        </div>
                                        <p class="mt-2 text-sm font-medium text-slate-900">66 GB of 100 GB</p>
                                    </div>
                                    <div class="rounded-3xl bg-slate-50 p-4">
                                        <p class="text-sm text-slate-500">Team Availability</p>
                                        <p class="mt-3 text-2xl font-semibold text-slate-900">91%</p>
                                    </div>
                                </div>
                            </div>

                            <div class="rounded-3xl bg-white p-6 shadow-sm border border-slate-200">
                                <h3 class="text-lg font-semibold text-slate-900">Quick Actions</h3>
                                <div class="mt-5 grid gap-3">
                                    <button class="rounded-2xl bg-slate-900 px-4 py-3 text-left text-sm font-medium text-white hover:bg-slate-800">Create new workspace</button>
                                    <button class="rounded-2xl border border-slate-200 bg-white px-4 py-3 text-left text-sm font-medium text-slate-700 hover:bg-slate-50">Manage members</button>
                                </div>
                            </div>
                        </aside>
                    </div>
                </main>
            </div>
</x-layout>
