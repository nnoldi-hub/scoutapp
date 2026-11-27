<!DOCTYPE html>
<html lang="ro" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    @php
        $pageTitle = $scout
            ? $scout->name.' · Scout de fotbal · rapoarte și evaluări de jucători'
            : 'ScoutPro · Vorbește despre fotbal. AI-ul face restul.';
        $pageDescription = $scout
            ? 'Rapoartele și evaluările de jucători ale lui '.$scout->name.': potențial, puncte forte, comparații și predicții urmărite. Cere acces la evaluările private.'
            : 'Înregistrează-ți analizele de fotbal cu vocea. ScoutPro le transcrie, face rapoarte de scouting cu AI și îți urmărește predicțiile.';
    @endphp
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ScoutPro">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:url" content="{{ url('/') }}">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-white text-gray-900">

    {{-- ================= Meniu ================= --}}
    <header class="absolute inset-x-0 top-0 z-20">
        <div class="max-w-6xl mx-auto px-5 h-16 flex items-center justify-between">
            <a href="{{ url('/') }}" class="flex items-center gap-2 font-extrabold text-lg text-white">
                <span class="text-2xl">⚽</span> ScoutPro
            </a>
            <nav class="flex items-center gap-4 text-sm font-semibold">
                @if ($scout)
                    <a href="#cum-citesti" class="hidden md:inline text-green-100 hover:text-white">Cum citești rapoartele</a>
                    <a href="#rapoarte" class="hidden sm:inline text-green-100 hover:text-white">Rapoarte</a>
                    <a href="#acces" class="bg-white text-gray-900 px-4 py-2 rounded-lg hover:bg-green-50">Cere acces</a>
                @else
                    <a href="#cum-functioneaza" class="hidden sm:inline text-green-100 hover:text-white">Cum funcționează</a>
                    <a href="#intrebari" class="hidden sm:inline text-green-100 hover:text-white">Întrebări</a>
                @endif
                @auth
                    <a href="{{ route('dashboard') }}" class="{{ $scout ? 'text-white hover:underline' : 'bg-white text-gray-900 px-4 py-2 rounded-lg hover:bg-green-50' }}">Aplicația mea →</a>
                @else
                    <a href="{{ route('login') }}" class="text-white hover:underline">Intră în cont</a>
                    @if (! $scout && config('scouting.registration_open'))
                        <a href="{{ route('register') }}" class="hidden sm:inline bg-white text-gray-900 px-4 py-2 rounded-lg hover:bg-green-50">Devino scout</a>
                    @endif
                @endauth
            </nav>
        </div>
    </header>

    @if ($scout)
        @include('landing._scout')
    @else
        @include('landing._generic')
    @endif

    <footer class="bg-gray-900 border-t border-white/10 text-gray-400 text-sm">
        <div class="max-w-6xl mx-auto px-5 py-8 flex flex-col sm:flex-row justify-between gap-3">
            <span>⚽ ScoutPro · scoutapp.ro</span>
            <span>Opiniile din analize aparțin autorilor lor.</span>
        </div>
    </footer>
</body>
</html>
