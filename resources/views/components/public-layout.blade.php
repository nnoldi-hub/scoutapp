@props([
    'title' => 'ScoutPro',
    'description' => 'Analize de fotbal vorbite, transformate de AI în rapoarte de scouting.',
])
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title }}</title>
    <meta name="description" content="{{ $description }}">

    {{-- Previzualizare frumoasă când linkul e trimis pe WhatsApp / Facebook --}}
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ScoutPro">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ url()->current() }}">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-100 text-gray-900">
    <nav class="bg-white border-b border-gray-100">
        <div class="max-w-3xl mx-auto px-4 h-14 flex items-center justify-between">
            <a href="{{ url('/') }}" class="flex items-center gap-2 font-bold text-lg">
                <span class="text-2xl">⚽</span> ScoutPro
            </a>
            @auth
                <a href="{{ route('dashboard') }}" class="text-sm text-indigo-600 font-semibold hover:underline">Aplicația mea →</a>
            @else
                @if (config('scouting.registration_open'))
                    <a href="{{ route('register') }}" class="text-sm bg-gray-900 text-white px-3 py-1.5 rounded-lg font-semibold">Devino scout</a>
                @else
                    <a href="{{ url('/') }}#acces" class="text-sm bg-gray-900 text-white px-3 py-1.5 rounded-lg font-semibold">Cere un raport</a>
                @endif
            @endauth
        </div>
    </nav>

    <main class="py-8">
        <div class="max-w-3xl mx-auto px-4 space-y-6">
            {{ $slot }}
        </div>
    </main>

    <footer class="text-center text-xs text-gray-400 pb-8">
        ScoutPro · opiniile aparțin autorului analizelor
    </footer>
</body>
</html>
