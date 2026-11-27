{{-- Etapa 4 - Raportul AI Scout --}}
@php($ai = $analysis->ai_data)

<div class="bg-white rounded-2xl shadow p-6 space-y-5" x-data="{ long: false }">
    <div class="flex items-center justify-between">
        <h3 class="font-semibold text-gray-800">🤖 AI Scout</h3>

        @if ($ai && $analysis->transcript && ! $analysis->isProcessing())
            <form method="POST" action="{{ route('analyses.analyze', $analysis) }}">
                @csrf
                <button class="text-sm text-indigo-600 hover:underline" title="Util după ce ai corectat transcrierea">🔁 Regenerează</button>
            </form>
        @endif
    </div>

    {{-- În lucru --}}
    @if ($analysis->status === 'analyzing')
        <div class="flex items-center gap-3 text-gray-600">
            <svg class="animate-spin h-5 w-5" viewBox="0 0 24 24" fill="none">
                <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" class="opacity-25"></circle>
                <path d="M4 12a8 8 0 018-8" stroke="currentColor" stroke-width="4" class="opacity-75"></path>
            </svg>
            AI Scout citește analiza și pregătește raportul…
        </div>

    {{-- Nu există încă raport --}}
    @elseif (! $ai)
        @if ($analysis->error_message && $analysis->transcript)
            <pre class="text-xs bg-red-50 text-red-800 p-3 rounded whitespace-pre-wrap">{{ $analysis->error_message }}</pre>
        @endif

        @if ($analysis->transcript && ! $analysis->isProcessing())
            <form method="POST" action="{{ route('analyses.analyze', $analysis) }}">
                @csrf
                <button class="px-4 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold">
                    🤖 Generează raportul AI
                </button>
            </form>
        @else
            <p class="text-gray-500">Raportul apare automat după transcriere.</p>
        @endif

    {{-- Raportul --}}
    @else
        {{-- Jucător detectat, dar inexistent în aplicație --}}
        @if (! $analysis->player && ! empty($ai['player_name']))
            <div class="flex items-center justify-between gap-3 bg-yellow-50 border border-yellow-200 rounded-lg p-3">
                <span class="text-sm text-yellow-900">Am detectat jucătorul <strong>{{ $ai['player_name'] }}</strong>.</span>
                <form method="POST" action="{{ route('analyses.link-player', $analysis) }}">
                    @csrf
                    <button class="text-sm font-semibold text-yellow-900 underline">➕ Leagă analiza de el</button>
                </form>
            </div>
        @endif

        {{-- Rezumat --}}
        @if (! empty($ai['summary_short']))
            <div>
                <div class="flex items-center justify-between mb-1">
                    <span class="text-xs uppercase tracking-wide text-gray-500"
                          x-text="long ? 'Rezumat · 2 minute' : 'Rezumat · 30 secunde'"></span>
                    @if (! empty($ai['summary_long']))
                        <button @click="long = !long" class="text-xs text-indigo-600 hover:underline"
                                x-text="long ? 'Varianta scurtă' : 'Citește mai mult'"></button>
                    @endif
                </div>
                <p x-show="!long" class="text-gray-900 text-lg leading-relaxed">{{ $ai['summary_short'] }}</p>
                @if (! empty($ai['summary_long']))
                    <p x-show="long" style="display: none" class="text-gray-800 leading-relaxed whitespace-pre-line">{{ $ai['summary_long'] }}</p>
                @endif
            </div>
        @endif

        {{-- Potențial --}}
        @if ($ai['potential'] ?? null)
            <div>
                <div class="flex items-center justify-between mb-1">
                    <span class="text-sm font-medium text-gray-700">Potențial</span>
                    <span class="text-xl font-bold text-gray-900">{{ number_format($ai['potential'], 1) }}<span class="text-sm text-gray-400">/10</span></span>
                </div>
                <div class="h-3 bg-gray-100 rounded-full overflow-hidden">
                    <div class="h-full bg-gradient-to-r from-yellow-400 to-green-500 rounded-full"
                         style="width: {{ $ai['potential'] * 10 }}%"></div>
                </div>
                @if (! empty($ai['potential_reason']))
                    <p class="text-sm text-gray-500 mt-1">{{ $ai['potential_reason'] }}</p>
                @endif
            </div>
        @endif

        {{-- Puncte forte / slabe --}}
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <div class="text-sm font-medium text-gray-700 mb-2">💪 Puncte forte</div>
                <div class="flex flex-wrap gap-2">
                    @forelse ($ai['strengths'] ?? [] as $item)
                        <span class="px-3 py-1 rounded-full bg-green-100 text-green-800 text-sm">{{ $item }}</span>
                    @empty
                        <span class="text-sm text-gray-400">—</span>
                    @endforelse
                </div>
            </div>
            <div>
                <div class="text-sm font-medium text-gray-700 mb-2">⚠️ Puncte slabe</div>
                <div class="flex flex-wrap gap-2">
                    @forelse ($ai['weaknesses'] ?? [] as $item)
                        <span class="px-3 py-1 rounded-full bg-red-100 text-red-800 text-sm">{{ $item }}</span>
                    @empty
                        <span class="text-sm text-gray-400">—</span>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Comparații --}}
        @if (! empty($ai['comparisons']))
            <div>
                <div class="text-sm font-medium text-gray-700 mb-2">🔁 Seamănă cu</div>
                <ul class="space-y-1">
                    @foreach ($ai['comparisons'] as $comparison)
                        <li class="text-sm">
                            <strong class="text-gray-900">{{ $comparison['player'] }}</strong>
                            @if ($comparison['reason'])
                                <span class="text-gray-600">: {{ $comparison['reason'] }}</span>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Rol și cluburi potrivite --}}
        @if (! empty($ai['ideal_role']) || ! empty($ai['ideal_clubs']))
            <div class="grid sm:grid-cols-2 gap-4 text-sm">
                @if (! empty($ai['ideal_role']))
                    <div>
                        <div class="font-medium text-gray-700">🎯 Rol ideal</div>
                        <div class="text-gray-900">{{ $ai['ideal_role'] }}</div>
                    </div>
                @endif
                @if (! empty($ai['ideal_clubs']))
                    <div>
                        <div class="font-medium text-gray-700">🏟 S-ar potrivi la</div>
                        <div class="text-gray-900">{{ implode(', ', $ai['ideal_clubs']) }}</div>
                    </div>
                @endif
            </div>
        @endif

        {{-- Predicții (Etapa 5: se pot salva pentru urmărire) --}}
        @if (! empty($ai['predictions']))
            @php($saved = \App\Models\Prediction::where('analysis_id', $analysis->id)->pluck('statement')->all())
            <div class="bg-indigo-50 rounded-lg p-4">
                <div class="flex items-center justify-between mb-2">
                    <div class="text-sm font-medium text-indigo-900">🔮 Predicții</div>
                    <a href="{{ route('predictions.index') }}" class="text-xs text-indigo-700 hover:underline">Toate predicțiile →</a>
                </div>
                <ul class="space-y-3">
                    @foreach ($ai['predictions'] as $prediction)
                        <li class="flex items-start justify-between gap-3">
                            <span class="text-sm text-indigo-900">
                                „{{ $prediction['statement'] }}”
                                @if ($prediction['target_year'])
                                    <span class="text-indigo-600">(până în {{ $prediction['target_year'] }})</span>
                                @endif
                            </span>

                            @if (in_array($prediction['statement'], $saved, true))
                                <span class="text-xs font-semibold text-green-700 shrink-0">✓ Urmărită</span>
                            @else
                                <form method="POST" action="{{ route('predictions.store') }}" class="shrink-0">
                                    @csrf
                                    <input type="hidden" name="statement" value="{{ $prediction['statement'] }}">
                                    <input type="hidden" name="analysis_id" value="{{ $analysis->id }}">
                                    <input type="hidden" name="source" value="ai">
                                    @if ($prediction['target_year'])
                                        <input type="hidden" name="target_date" value="{{ $prediction['target_year'] }}-12-31">
                                    @endif
                                    <button class="text-xs font-semibold px-2 py-1 rounded bg-indigo-600 hover:bg-indigo-700 text-white">
                                        + Urmărește
                                    </button>
                                </form>
                            @endif
                        </li>
                    @endforeach
                </ul>
                <p class="text-xs text-indigo-600 mt-3">Predicțiile urmărite apar la „🔮 Predicții”. Când ajung la termen, marchezi dacă s-au adeverit.</p>
            </div>
        @endif

        {{-- Etichete --}}
        @if (! empty($ai['tags']))
            <div class="flex flex-wrap gap-2">
                @foreach ($ai['tags'] as $tag)
                    <span class="px-2 py-0.5 rounded bg-gray-100 text-gray-600 text-xs">#{{ $tag }}</span>
                @endforeach
            </div>
        @endif
    @endif
</div>
