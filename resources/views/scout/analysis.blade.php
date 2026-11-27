@php
    $title = $analysis->title.' · analiză de '.$scout->name;
    $description = $analysis->summary ?: 'Ascultă analiza pe ScoutPro.';
@endphp

<x-public-layout :title="$title" :description="$description">

    @if (! $analysis->is_public || ! $scout->profile_public)
        <div class="bg-yellow-50 border border-yellow-200 text-yellow-900 rounded-lg p-3 text-sm">
            👁 Previzualizare: această pagină <strong>nu e încă publică</strong>
            ({{ ! $scout->profile_public ? 'profilul tău e privat' : 'analiza e privată' }}). Doar tu o vezi.
        </div>
    @endif

    {{-- Antet --}}
    <div class="bg-white rounded-2xl shadow p-6 space-y-4">
        <a href="{{ route('scout.show', $scout->username) }}" class="text-sm text-indigo-600 hover:underline">
            ← {{ $scout->name }} ({{ '@'.$scout->username }})
        </a>
        <div>
            <h1 class="text-2xl font-bold">{{ $analysis->title }}</h1>
            <div class="text-gray-500 text-sm mt-1">
                @if ($analysis->player)
                    ⚽ {{ $analysis->player->name }}
                    @if ($analysis->player->subtitle()) ({{ $analysis->player->subtitle() }}) @endif ·
                @endif
                {{ $analysis->created_at->format('d.m.Y') }} · {{ $analysis->durationLabel() }}
            </div>
        </div>

        {{-- Audio --}}
        <div x-data="{ rate: 1 }">
            <audio x-ref="player" controls preload="metadata" class="w-full"
                   src="{{ route('scout.audio', [$scout->username, $analysis]) }}"
                   @loadedmetadata="
                       if ($el.duration === Infinity) {
                           $el.currentTime = 1e101;
                           $el.addEventListener('timeupdate', function fix() {
                               $el.removeEventListener('timeupdate', fix);
                               $el.currentTime = 0;
                           });
                       }
                   "></audio>
            <div class="flex gap-2 mt-3">
                <template x-for="r in [1, 1.5, 2]">
                    <button @click="rate = r; $refs.player.playbackRate = r"
                            :class="rate === r ? 'bg-gray-900 text-white' : 'bg-gray-100 text-gray-700'"
                            class="px-3 py-1 rounded-full text-sm font-semibold" x-text="r + 'x'"></button>
                </template>
            </div>
        </div>

        @include('scout._share', [
            'shareUrl' => route('scout.analysis', [$scout->username, $analysis]),
            'shareText' => $analysis->title.' (analiză de '.$scout->name.'):',
        ])
    </div>

    {{-- Raport AI --}}
    @include('scout._report')

    {{-- Transcriere completă --}}
    @if ($analysis->transcript)
        <div class="bg-white rounded-2xl shadow p-6" x-data="{ open: false }">
            <button @click="open = !open" class="font-semibold text-gray-800 w-full text-left flex justify-between">
                📝 Transcrierea completă
                <span class="text-indigo-600 text-sm" x-text="open ? 'Ascunde' : 'Arată'"></span>
            </button>
            <div x-show="open" style="display: none" class="mt-3 text-gray-800 leading-relaxed whitespace-pre-line">{{ $analysis->transcript }}</div>
        </div>
    @endif
</x-public-layout>
