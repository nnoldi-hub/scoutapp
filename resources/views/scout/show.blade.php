@php
    $accuracyText = $stats['accuracy'] !== null ? $stats['accuracy'].'% predicții confirmate' : 'predicții în așteptare';
    $description = $analyses->count().' analize · '.$accuracyText.' · ScoutPro';
@endphp

<x-public-layout :title="$scout->name.' · Scout pe ScoutPro'" :description="$description">

    @if (! $scout->profile_public)
        <div class="bg-yellow-50 border border-yellow-200 text-yellow-900 rounded-lg p-3 text-sm">
            👁 Previzualizare: profilul tău e <strong>privat</strong>. Doar tu vezi pagina aceasta.
            <a href="{{ route('scout.edit') }}" class="underline font-semibold">Fă-l public</a>
        </div>
    @endif

    {{-- Antet --}}
    <div class="bg-white rounded-2xl shadow p-6">
        <div class="flex items-center gap-4">
            <div class="w-20 h-20 rounded-full bg-gray-900 text-white text-2xl font-bold flex items-center justify-center shrink-0">
                {{ collect(preg_split('/\s+/', trim($scout->name)))->filter()->take(2)->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('') }}
            </div>
            <div>
                <h1 class="text-2xl font-bold">{{ $scout->name }}</h1>
                <div class="text-gray-500">{{ '@'.$scout->username }} · scout</div>
            </div>
        </div>

        @if ($scout->bio)
            <p class="mt-4 text-gray-700 whitespace-pre-line">{{ $scout->bio }}</p>
        @endif

        <div class="grid grid-cols-3 gap-3 mt-6 text-center">
            <div class="bg-gray-50 rounded-xl p-3">
                <div class="text-2xl font-bold">{{ $analyses->count() }}</div>
                <div class="text-xs text-gray-500">analize</div>
            </div>
            <div class="bg-gray-50 rounded-xl p-3">
                <div class="text-2xl font-bold">{{ $playersCount }}</div>
                <div class="text-xs text-gray-500">jucători analizați</div>
            </div>
            <div class="bg-gray-900 text-white rounded-xl p-3">
                <div class="text-2xl font-bold">{{ $stats['accuracy'] !== null ? $stats['accuracy'].'%' : '—' }}</div>
                <div class="text-xs text-gray-300">precizie ({{ $stats['confirmed'] }}/{{ $stats['confirmed'] + $stats['failed'] }})</div>
            </div>
        </div>

        <div class="mt-5">
            @include('scout._share', [
                'shareUrl' => route('scout.show', $scout->username),
                'shareText' => 'Uite analizele mele de fotbal pe ScoutPro:',
            ])
        </div>
    </div>

    {{-- Analize --}}
    <div>
        <h2 class="font-semibold text-gray-800 mb-2">🎙 Analize</h2>
        <div class="bg-white rounded-2xl shadow divide-y">
            @forelse ($analyses as $analysis)
                <a href="{{ route('scout.analysis', [$scout->username, $analysis]) }}" class="block p-4 hover:bg-gray-50">
                    <div class="flex items-center justify-between gap-3">
                        <div class="font-medium">{{ $analysis->title }}</div>
                        <span class="text-sm text-gray-500 shrink-0">{{ $analysis->durationLabel() }}</span>
                    </div>
                    <div class="text-sm text-gray-500">
                        @if ($analysis->player) ⚽ {{ $analysis->player->name }} · @endif
                        {{ $analysis->created_at->format('d.m.Y') }}
                    </div>
                    @if ($analysis->summary)
                        <p class="text-sm text-gray-700 mt-1">{{ $analysis->summary }}</p>
                    @endif
                </a>
            @empty
                <p class="p-4 text-gray-500">Încă nicio analiză publică.</p>
            @endforelse
        </div>
    </div>

    {{-- Predicții --}}
    @if ($predictions->isNotEmpty())
        <div>
            <h2 class="font-semibold text-gray-800 mb-2">🔮 Predicții</h2>
            <div class="bg-white rounded-2xl shadow divide-y">
                @foreach ($predictions as $prediction)
                    <div class="p-4 flex items-start justify-between gap-3">
                        <div>
                            <p class="text-gray-900">„{{ $prediction->statement }}”</p>
                            <p class="text-xs text-gray-500 mt-1">
                                făcută pe {{ $prediction->created_at->format('d.m.Y') }}
                                @if ($prediction->target_date) · termen {{ $prediction->target_date->format('d.m.Y') }} @endif
                            </p>
                        </div>
                        <span class="text-xs font-semibold shrink-0">{{ $prediction->statusLabel() }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</x-public-layout>
