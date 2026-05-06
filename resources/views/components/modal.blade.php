@props([
    'id' => 'modal',
    'title' => 'Modal Title',
])

<div
    id="{{ $id }}"
    class="modal fixed inset-0 z-50 hidden items-end justify-center overflow-y-auto bg-slate-950/40 px-4 py-6 text-center sm:items-center sm:px-6"
    role="dialog"
    aria-modal="true"
    aria-labelledby="{{ $id }}-title"
>
    <div class="modal-backdrop fixed inset-0 bg-slate-950/60" data-modal-close="{{ $id }}"></div>

    <div class="relative inline-block w-full max-w-3xl transform overflow-hidden rounded-3xl bg-white text-left align-bottom shadow-2xl transition-all duration-300 sm:align-middle">
        <div class="flex items-start justify-between border-b border-slate-200 px-6 py-4">
            <div>
                <h3 id="{{ $id }}-title" class="text-lg font-semibold text-slate-900">{{ $title }}</h3>
            </div>
            <button type="button" class="text-slate-500 hover:text-slate-900" data-modal-close="{{ $id }}">
                <span class="sr-only">Close modal</span>
                <svg class="h-5 w-5" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M6 6L14 14M14 6L6 14" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        </div>

        <div class="px-6 py-5">
            {{ $slot }}
        </div>

        @isset($footer)
            <div class="border-t border-slate-200 px-6 py-4 flex flex-wrap gap-3 justify-end">
                {{ $footer }}
            </div>
        @endisset
    </div>
</div>
