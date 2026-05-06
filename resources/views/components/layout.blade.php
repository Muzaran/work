<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Mozart Space' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-slate-50 text-slate-900">
    <div class="min-h-screen">
        <div class="flex min-h-screen">
            <x-sidebar />

            <div class="flex-1 flex flex-col">
                <x-navbar />

                <main class="flex-1 p-6 min-h-screen">
                    {{ $slot }}
                </main>
            </div>
        </div>
    </div>
</body>
</html>
