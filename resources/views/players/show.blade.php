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

            {{-- Buton înregistrare --}}
            <a href="{{ route('analyses.create', ['player' => $player->id]) }}"
               class="block bg-red-600 hover:bg-red-700 text-white rounded-2xl shadow p-5 text-center font-bold text-lg">
                🎙 Înregistrează o analiză despre {{ $player->name }}
            </a>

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
                        @if ($analysis->transcript)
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
