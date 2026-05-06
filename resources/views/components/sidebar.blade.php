<aside id="sidebar" class="w-72 bg-white border-r border-slate-200 shadow-sm transition-all duration-300">
    <div class="px-6 py-5 border-b border-slate-200 flex items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-semibold text-slate-900 sidebar-title">Mozart Space</h1>
            <p class="mt-1 text-sm text-slate-500 sidebar-title">Workspace dashboard</p>
        </div>
        <button id="sidebar-toggle" type="button" class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-slate-200 text-slate-700 hover:border-slate-300">
            <span class="sr-only">Toggle sidebar</span>
            <svg id="sidebar-toggle-icon" class="h-5 w-5 transition-transform duration-300" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M8 6L12 10L8 14" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </button>
    </div>
    <nav class="px-4 py-6 space-y-1">
        <a href="/dashboard" class="sidebar-item flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-medium {{ request()->is('dashboard') || request()->is('/') ? 'text-slate-900 bg-slate-100' : 'text-slate-700 hover:bg-slate-100' }}">
            <span class="inline-flex h-9 w-9 items-center justify-center rounded-2xl bg-slate-200 text-slate-700">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M3 9.5L12 3L21 9.5V20.5C21 21.3284 20.3284 22 19.5 22H4.5C3.67157 22 3 21.3284 3 20.5V9.5Z" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M9 22V13H15V22" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </span>
            <span class="sidebar-label">Dashboard</span>
        </a>
        <a href="/video-editing" class="sidebar-item flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-medium {{ request()->is('video-editing') ? 'text-slate-900 bg-slate-100' : 'text-slate-700 hover:bg-slate-100' }}">
            <span class="inline-flex h-9 w-9 items-center justify-center rounded-2xl bg-slate-200 text-slate-700">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M15 10L11 7L11 13L15 10Z" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M21 12C21 16.9706 16.9706 21 12 21C7.02944 21 3 16.9706 3 12C3 7.02944 7.02944 3 12 3C16.9706 3 21 7.02944 21 12Z" stroke="currentColor" stroke-width="1.75"/>
                </svg>
            </span>
            <span class="sidebar-label">Video Editing</span>
        </a>
        <a href="/web-programming" class="sidebar-item flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-medium {{ request()->is('web-programming') ? 'text-slate-900 bg-slate-100' : 'text-slate-700 hover:bg-slate-100' }}">
            <span class="inline-flex h-9 w-9 items-center justify-center rounded-2xl bg-slate-200 text-slate-700">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M14 2H6C4.89543 2 4 2.89543 4 4V20C4 21.1046 4.89543 22 6 22H18C19.1046 22 20 21.1046 20 20V8L14 2Z" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M14 2V8H20" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M16 13H8" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M16 17H8" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M10 9H8" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </span>
            <span class="sidebar-label">Web Programming</span>
        </a>
        <a href="/finance" class="sidebar-item flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-medium {{ request()->is('finance') ? 'text-slate-900 bg-slate-100' : 'text-slate-700 hover:bg-slate-100' }}">
            <span class="inline-flex h-9 w-9 items-center justify-center rounded-2xl bg-slate-200 text-slate-700">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M17 21V19C17 17.9391 16.5786 16.9217 15.8284 16.1716C15.0783 15.4214 14.0609 15 13 15H11C9.93913 15 8.92172 15.4214 8.17157 16.1716C7.42143 16.9217 7 17.9391 7 19V21" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M12 11C14.2091 11 16 9.20914 16 7C16 4.79086 14.2091 3 12 3C9.79086 3 8 4.79086 8 7C8 9.20914 9.79086 11 12 11Z" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </span>
            <span class="sidebar-label">Finance</span>
        </a>
        <a href="/settings" class="sidebar-item flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-medium {{ request()->is('settings') ? 'text-slate-900 bg-slate-100' : 'text-slate-700 hover:bg-slate-100' }}">
            <span class="inline-flex h-9 w-9 items-center justify-center rounded-2xl bg-slate-200 text-slate-700">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 15.5C13.3807 15.5 14.5 14.3807 14.5 13C14.5 11.6193 13.3807 10.5 12 10.5C10.6193 10.5 9.5 11.6193 9.5 13C9.5 14.3807 10.6193 15.5 12 15.5Z" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M19.4 15C19.3 14.2 18.9 13.5 18.3 13L19 11.3L17.5 9.7L15.8 10.4C15.2 9.9 14.5 9.6 13.7 9.5L13.3 7H10.7L10.3 9.5C9.5 9.6 8.8 9.9 8.2 10.4L6.5 9.7L5 11.3L5.7 13C5.1 13.5 4.7 14.2 4.6 15L6.2 15.6C6.3 16.2 6.6 16.8 7.1 17.2L6.5 18.8L8.1 19.9L9.2 19.3C9.8 19.6 10.4 19.8 11.1 19.9L11.4 22H13.6L13.9 19.9C14.6 19.8 15.2 19.6 15.8 19.3L16.9 19.9L18.5 18.8L17.9 17.2C18.4 16.8 18.7 16.2 18.8 15.6L19.4 15Z" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </span>
            <span class="sidebar-label">Settings</span>
        </a>
    </nav>
</aside>
