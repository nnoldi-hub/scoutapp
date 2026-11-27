<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $player->name }}</h2>
            <a href="{{ route('players.index') }}" class="text-sm text-indigo-600 hover:underline">← Toți jucătorii</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            @if (session('status'))
                <div class="bg-green-50 text-green-800 border border-green-200 rounded-lg p-3">{{ session('status') }}</div>
            @endif

            {{-- Fișa jucătorului --}}
            <div class="bg-white rounded-2xl shadow p-6">
                <div class="flex items-start gap-5">
                    <div class="w-20 h-20 rounded-full bg-indigo-100 text-indigo-700 text-2xl font-bold flex items-center justify-center shrink-0">
                        {{ $player->initials() }}
                    </div>
                    <div class="flex-1">
                        <div class="text-2xl font-bold text-gray-900">{{ $player->name }}</div>
                        <div class="text-gray-500">{{ $player->subtitle() ?: 'Fără detalii încă' }}</div>
                    </div>
                    <a href="{{ route('players.edit', $player) }}" class="text-sm text-indigo-600 hover:underline shrink-0">✏️ Editează</a>
                </div>

                <dl class="grid grid-cols-2 sm:grid-cols-3 gap-4 mt-6 text-sm">
                    @php
                        $details = [
                        'Poziție' => $player->position,
                        'Club' => $player->club,
                        'Campionat' => $player->league,
                        'Naționalitate' => $player->nationality,
                        'Vârstă' => $player->age() ? $player->age().' ani ('.$player->birth_date->format('d.m.Y').')' : null,
                        'Picior' => $player->foot ? ucfirst($player->foot) : null,
                        'Înălțime' => $player->height_cm ? $player->height_cm.' cm' : null,
                    ];
                    @endphp
                    @foreach ($details as $label => $value)
                        <div>
                            <dt class="text-gray-500">{{ $label }}</dt>
                            <dd class="font-medium text-gray-900">{{ $value ?? '—' }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>

            {{-- Etapa 4: ce spun analizele AI despre jucător --}}
            @php
                $withAi = $analyses->filter(fn ($a) => is_array($a->ai_data));
                $avgPotential = $withAi->map(fn ($a) => $a->ai_data['potential'] ?? null)->filter()->avg();
                $topStrengths = $withAi->flatMap(fn ($a) => $a->ai_data['strengths'] ?? [])
                    ->map(fn ($x) => mb_strtolower($x))->countBy()->sortDesc()->keys()->take(6);
                $topComparisons = $withAi->flatMap(fn ($a) => collect($a->ai_data['comparisons'] ?? [])->pluck('player'))
                    ->countBy()->sortDesc()->keys()->take(3);
            @endphp

            @if ($withAi->isNotEmpty())
                <div class="bg-white rounded-2xl shadow p-6 space-y-4">
                    <div class="flex items-center justify-between">
                        <h3 class="font-semibold text-gray-800">🤖 Profil din analizele mele</h3>
                        <span class="text-xs text-gray-500">din {{ $withAi->count() }} {{ $withAi->count() === 1 ? 'analiză' : 'analize' }}</span>
                    </div>

                    @if ($avgPotential)
                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <span class="text-sm font-medium text-gray-700">Potențial mediu</span>
                                <span class="text-xl font-bold text-gray-900">{{ number_format($avgPotential, 1) }}<span class="text-sm text-gray-400">/10</span></span>
                            </div>
                            <div class="h-3 bg-gray-100 rounded-full overflow-hidden">
                                <div class="h-full bg-gradient-to-r from-yellow-400 to-green-500 rounded-full" style="width: {{ $avgPotential * 10 }}%"></div>
                            </div>
                        </div>
                    @endif

                    @if ($topStrengths->isNotEmpty())
                        <div class="flex flex-wrap gap-2">
                            @foreach ($topStrengths as $strength)
                                <span class="px-3 py-1 rounded-full bg-green-100 text-green-800 text-sm">{{ $strength }}</span>
                            @endforeach
                        </div>
                    @endif

                    @if ($topComparisons->isNotEmpty())
                        <p class="text-sm text-gray-700">🔁 Seamănă cu: <strong>{{ $topComparisons->implode(', ') }}</strong></p>
                    @endif
                </div>
            @endif

            {{-- Buton înregistrare --}}
            <a href="{{ route('analyses.create', ['player' => $player->id]) }}"
               class="block bg-red-600 hover:bg-red-700 text-white rounded-2xl shadow p-5 text-center font-bold text-lg">
                🎙 Înregistrează o analiză despre {{ $player->name }}
            </a>

            {{-- Etapa 5: predicțiile mele despre jucător --}}
            @if ($predictions->isNotEmpty())
                <div class="bg-white rounded-2xl shadow p-6">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="font-semibold text-gray-800">🔮 Predicțiile mele ({{ $predictions->count() }})</h3>
                        <a href="{{ route('predictions.index') }}" class="text-sm text-indigo-600 hover:underline">Gestionează →</a>
                    </div>
                    <ul class="divide-y">
                        @foreach ($predictions as $prediction)
                            <li class="py-2 flex items-start justify-between gap-3">
                                <span class="text-sm text-gray-900">
                                    „{{ $prediction->statement }}”
                                    @if ($prediction->target_date)
                                        <span class="text-gray-500">(până la {{ $prediction->target_date->format('d.m.Y') }})</span>
                                    @endif
                                </span>
                                <span class="text-xs font-semibold shrink-0">{{ $prediction->statusLabel() }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Analizele mele despre jucător --}}
            <div class="bg-white rounded-2xl shadow p-6">
                <h3 class="font-semibold text-gray-800 mb-4">Analizele mele ({{ $analyses->count() }})</h3>

                @forelse ($analyses as $analysis)
                    <a href="{{ route('analyses.show', $analysis) }}"
                       class="block py-3 border-b last:border-0 hover:bg-gray-50 -mx-2 px-2 rounded">
                        <div class="flex items-center justify-between">
                            <div class="font-medium text-gray-900">{{ $analysis->title }}</div>
                            <span class="text-sm text-gray-500">
                                {{ $analysis->created_at->format('d.m.Y') }} · {{ $analysis->durationLabel() }}
                            </span>
                        </div>
                        @if ($analysis->summary)
                            <p class="text-sm text-gray-600 mt-1">{{ $analysis->summary }}</p>
                            @if (data_get($analysis->ai_data, 'potential'))
                                <span class="inline-block mt-1 text-xs font-semibold px-2 py-0.5 rounded-full bg-green-100 text-green-800">
                                    Potențial {{ number_format(data_get($analysis->ai_data, 'potential'), 1) }}/10
                                </span>
                            @endif
                        @elseif ($analysis->transcript)
                            <p class="text-sm text-gray-600 mt-1">{{ \Illuminate\Support\Str::limit($analysis->transcript, 180) }}</p>
                        @else
                            <p class="text-sm text-gray-400 mt-1">{{ $analysis->statusLabel() }}</p>
                        @endif
                    </a>
                @empty
                    <p class="text-gray-500">Încă nu ai nicio analiză despre {{ $player->name }}.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
