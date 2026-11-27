<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">⚽ Jucători</h2>
            <a href="{{ route('players.create') }}"
               class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-4 py-2 rounded-lg">
                ➕ Adaugă jucător
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">

            <form method="GET" action="{{ route('players.index') }}">
                <input type="search" name="q" value="{{ $q }}" placeholder="Caută după nume sau club…"
                       class="w-full border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
            </form>

            <div class="bg-white rounded-2xl shadow divide-y">
                @forelse ($players as $player)
                    <a href="{{ route('players.show', $player) }}" class="flex items-center gap-4 p-4 hover:bg-gray-50">
                        <div class="w-12 h-12 rounded-full bg-indigo-100 text-indigo-700 font-bold flex items-center justify-center shrink-0">
                            {{ $player->initials() }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="font-medium text-gray-900">{{ $player->name }}</div>
                            <div class="text-sm text-gray-500 truncate">{{ $player->subtitle() ?: 'Fără detalii încă' }}</div>
                        </div>
                        <span class="text-sm text-gray-600 shrink-0">
                            🎙 {{ $player->analyses_count }}
                        </span>
                    </a>
                @empty
                    <div class="p-6 text-gray-500">
                        @if ($q)
                            Niciun jucător găsit pentru „{{ $q }}”.
                            <a href="{{ route('players.create') }}" class="text-indigo-600 hover:underline">Adaugă-l acum</a>.
                        @else
                            Încă nu ai adăugat niciun jucător.
                        @endif
                    </div>
                @endforelse
            </div>

            {{ $players->links() }}
        </div>
    </div>
</x-app-layout>
