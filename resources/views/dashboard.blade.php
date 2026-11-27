<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Salut, {{ auth()->user()->name }} 👋
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Butonul principal --}}
            <a href="{{ route('analyses.create') }}"
               class="block bg-red-600 hover:bg-red-700 text-white rounded-2xl shadow-lg p-8 text-center transition">
                <div class="text-5xl mb-2">🎙</div>
                <div class="text-2xl font-bold">Înregistrează o analiză</div>
                <div class="text-red-100 mt-1">Apasă și vorbește despre un jucător</div>
            </a>

            {{-- Solicitări noi de acces --}}
            @if ($newRequests > 0)
                <a href="{{ route('access-requests.index') }}"
                   class="block bg-indigo-50 border-2 border-indigo-200 rounded-2xl p-4 hover:bg-indigo-100">
                    <div class="font-semibold text-indigo-900">
                        📬 {{ $newRequests }} {{ $newRequests === 1 ? 'solicitare nouă' : 'solicitări noi' }} de acces
                    </div>
                    <div class="text-sm text-indigo-800">Cineva vrea să-ți vadă evaluările. Vezi cine →</div>
                </a>
            @endif

            {{-- Predicții ajunse la termen --}}
            @if ($predictionStats['due'] > 0)
                <a href="{{ route('predictions.index') }}"
                   class="block bg-orange-50 border-2 border-orange-200 rounded-2xl p-4 hover:bg-orange-100">
                    <div class="font-semibold text-orange-900">
                        ⏰ {{ $predictionStats['due'] }} {{ $predictionStats['due'] === 1 ? 'predicție a ajuns' : 'predicții au ajuns' }} la termen
                    </div>
                    <div class="text-sm text-orange-800">S-au adeverit? Marchează-le ca să-ți crească precizia →</div>
                </a>
            @endif

            {{-- Statistici --}}
            <div class="grid grid-cols-3 gap-4">
                <a href="{{ route('analyses.index') }}" class="bg-white rounded-2xl shadow p-6 hover:bg-gray-50">
                    <div class="text-gray-500 text-sm">🎙 Analize</div>
                    <div class="text-3xl font-bold text-gray-900">{{ $total }}</div>
                    <div class="text-indigo-600 text-sm font-semibold mt-1">Vezi toate →</div>
                </a>
                <a href="{{ route('players.index') }}" class="bg-white rounded-2xl shadow p-6 hover:bg-gray-50">
                    <div class="text-gray-500 text-sm">⚽ Jucători</div>
                    <div class="text-3xl font-bold text-gray-900">{{ $playersCount }}</div>
                    <div class="text-indigo-600 text-sm font-semibold mt-1">Vezi lista →</div>
                </a>
                <a href="{{ route('predictions.index') }}" class="bg-white rounded-2xl shadow p-6 hover:bg-gray-50">
                    <div class="text-gray-500 text-sm">🔮 Precizie</div>
                    <div class="text-3xl font-bold text-gray-900">
                        {{ $predictionStats['accuracy'] !== null ? $predictionStats['accuracy'].'%' : '—' }}
                    </div>
                    <div class="text-indigo-600 text-sm font-semibold mt-1">{{ $predictionStats['total'] }} predicții →</div>
                </a>
            </div>

            {{-- Etapa 6: profil public --}}
            @php($me = auth()->user())
            <div class="bg-white rounded-2xl shadow p-6 flex items-center justify-between gap-3">
                <div>
                    <div class="font-semibold text-gray-800">🪪 Profilul meu de scout</div>
                    <div class="text-sm text-gray-500">
                        @if (! $me->username)
                            Alege-ți un nume și fă-ți profilul public, ca să-l poți trimite prietenilor.
                        @else
                            {{ $me->profile_public ? '🌍 Public' : '🔒 Privat' }} · /scout/{{ $me->username }}
                        @endif
                    </div>
                </div>
                <div class="flex gap-3 shrink-0 text-sm font-semibold">
                    @if ($me->username)
                        <a href="{{ route('scout.show', $me->username) }}" class="text-indigo-600 hover:underline">Vezi</a>
                    @endif
                    <a href="{{ route('scout.edit') }}" class="text-indigo-600 hover:underline">Setări</a>
                </div>
            </div>

            {{-- Ultimele analize --}}
            <div class="bg-white rounded-2xl shadow p-6">
                <h3 class="font-semibold text-gray-800 mb-4">Ultimele analize</h3>

                @forelse ($recent as $analysis)
                    <a href="{{ route('analyses.show', $analysis) }}"
                       class="flex items-center justify-between py-3 border-b last:border-0 hover:bg-gray-50 -mx-2 px-2 rounded">
                        <div>
                            <div class="font-medium text-gray-900">{{ $analysis->title }}</div>
                            <div class="text-sm text-gray-500">
                                @if ($analysis->player) ⚽ {{ $analysis->player->name }} · @endif
                                {{ $analysis->created_at->format('d.m.Y H:i') }}
                            </div>
                        </div>
                        <span class="text-sm text-gray-600">{{ $analysis->durationLabel() }}</span>
                    </a>
                @empty
                    <p class="text-gray-500">Încă nu ai nicio analiză. Apasă butonul roșu de mai sus!</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
