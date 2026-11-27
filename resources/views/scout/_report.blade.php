{{-- Raportul AI, doar pentru citire (pagini publice). Variabile: $analysis --}}
@php($ai = $analysis->ai_data)

@if (is_array($ai))
    <div class="bg-white rounded-2xl shadow p-6 space-y-5" x-data="{ long: false }">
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

        @if ($ai['potential'] ?? null)
            <div>
                <div class="flex items-center justify-between mb-1">
                    <span class="text-sm font-medium text-gray-700">Potențial</span>
                    <span class="text-xl font-bold">{{ number_format($ai['potential'], 1) }}<span class="text-sm text-gray-400">/10</span></span>
                </div>
                <div class="h-3 bg-gray-100 rounded-full overflow-hidden">
                    <div class="h-full bg-gradient-to-r from-yellow-400 to-green-500 rounded-full" style="width: {{ $ai['potential'] * 10 }}%"></div>
                </div>
            </div>
        @endif

        <div class="grid sm:grid-cols-2 gap-4">
            @if (! empty($ai['strengths']))
                <div>
                    <div class="text-sm font-medium text-gray-700 mb-2">💪 Puncte forte</div>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($ai['strengths'] as $item)
                            <span class="px-3 py-1 rounded-full bg-green-100 text-green-800 text-sm">{{ $item }}</span>
                        @endforeach
                    </div>
                </div>
            @endif
            @if (! empty($ai['weaknesses']))
                <div>
                    <div class="text-sm font-medium text-gray-700 mb-2">⚠️ Puncte slabe</div>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($ai['weaknesses'] as $item)
                            <span class="px-3 py-1 rounded-full bg-red-100 text-red-800 text-sm">{{ $item }}</span>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        @if (! empty($ai['comparisons']))
            <div>
                <div class="text-sm font-medium text-gray-700 mb-2">🔁 Seamănă cu</div>
                <ul class="space-y-1">
                    @foreach ($ai['comparisons'] as $comparison)
                        <li class="text-sm">
                            <strong>{{ $comparison['player'] }}</strong>
                            @if ($comparison['reason'])
                                <span class="text-gray-600">: {{ $comparison['reason'] }}</span>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (! empty($ai['predictions']))
            <div class="bg-indigo-50 rounded-lg p-4">
                <div class="text-sm font-medium text-indigo-900 mb-2">🔮 Predicții</div>
                <ul class="space-y-1">
                    @foreach ($ai['predictions'] as $prediction)
                        <li class="text-sm text-indigo-900">
                            „{{ $prediction['statement'] }}”
                            @if ($prediction['target_year'])
                                <span class="text-indigo-600">(până în {{ $prediction['target_year'] }})</span>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
@endif
