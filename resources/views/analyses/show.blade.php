<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $analysis->title }}</h2>
            <a href="{{ route('analyses.index') }}" class="text-sm text-indigo-600 hover:underline">← Toate analizele</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            @if (session('status'))
                <div class="bg-green-50 text-green-800 border border-green-200 rounded-lg p-3">
                    {{ session('status') }}
                </div>
            @endif

            {{-- Jucătorul analizat --}}
            <div class="bg-white rounded-2xl shadow p-4" x-data="{ changing: false }">
                <div class="flex items-center justify-between gap-3">
                    @if ($analysis->player)
                        <a href="{{ route('players.show', $analysis->player) }}" class="flex items-center gap-3 group">
                            <div class="w-10 h-10 rounded-full bg-indigo-100 text-indigo-700 font-bold flex items-center justify-center">
                                {{ $analysis->player->initials() }}
                            </div>
                            <div>
                                <div class="font-semibold text-gray-900 group-hover:underline">{{ $analysis->player->name }}</div>
                                <div class="text-sm text-gray-500">{{ $analysis->player->subtitle() }}</div>
                            </div>
                        </a>
                    @else
                        <span class="text-gray-500">⚽ Nu ai ales încă jucătorul analizat.</span>
                    @endif
                    <button @click="changing = !changing" class="text-sm text-indigo-600 hover:underline shrink-0"
                            x-text="changing ? 'Renunță' : '{{ $analysis->player ? 'Schimbă' : 'Alege jucătorul' }}'"></button>
                </div>

                <form x-show="changing" style="display: none" method="POST" action="{{ route('analyses.update', $analysis) }}"
                      class="mt-4 flex gap-2">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="title" value="{{ $analysis->title }}">
                    <select name="player_id" class="flex-1 border-gray-300 rounded-lg">
                        <option value="">— fără jucător —</option>
                        @foreach ($players as $p)
                            <option value="{{ $p->id }}" @selected((int) $analysis->player_id === (int) $p->id)>{{ $p->name }}</option>
                        @endforeach
                    </select>
                    <button class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-semibold">Salvează</button>
                </form>
                <p x-show="changing" style="display: none" class="text-xs text-gray-500 mt-2">
                    Nu e în listă? <a href="{{ route('players.create') }}" class="text-indigo-600 hover:underline">Adaugă jucătorul</a>.
                </p>
            </div>

            {{-- Player audio --}}
            <div class="bg-white rounded-2xl shadow p-6" x-data="{ rate: 1 }">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-semibold text-gray-800">🎙 Ascultă analiza</h3>
                    <span class="text-sm text-gray-500">
                        {{ $analysis->created_at->format('d.m.Y H:i') }} · {{ $analysis->durationLabel() }}
                    </span>
                </div>

                <audio x-ref="player" controls preload="metadata" class="w-full"
                       src="{{ route('analyses.audio', $analysis) }}"
                       @loadedmetadata="
                           if ($el.duration === Infinity) {
                               $el.currentTime = 1e101;
                               $el.addEventListener('timeupdate', function fix() {
                                   $el.removeEventListener('timeupdate', fix);
                                   $el.currentTime = 0;
                               });
                           }
                       "></audio>

                <div class="flex gap-2 mt-4">
                    <template x-for="r in [1, 1.5, 2]">
                        <button @click="rate = r; $refs.player.playbackRate = r"
                                :class="rate === r ? 'bg-gray-900 text-white' : 'bg-gray-100 text-gray-700'"
                                class="px-3 py-1 rounded-full text-sm font-semibold"
                                x-text="r + 'x'"></button>
                    </template>
                </div>
            </div>

            {{-- Etapa 4: raportul AI Scout --}}
            @include('analyses._ai')

            {{-- Transcriere --}}
            <div class="bg-white rounded-2xl shadow p-6"
                 x-data="{
                     editing: false,
                     label: @js($analysis->statusLabel()),
                     init() {
                         @if ($analysis->isProcessing())
                             const timer = setInterval(async () => {
                                 const res = await fetch(@js(route('analyses.status', $analysis)), { headers: { Accept: 'application/json' } });
                                 if (!res.ok) return;
                                 const data = await res.json();
                                 this.label = data.label;
                                 if (!data.processing) { clearInterval(timer); window.location.reload(); }
                             }, 3000);
                         @endif
                     }
                 }">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="font-semibold text-gray-800">📝 Transcriere</h3>
                    <div class="flex items-center gap-3">
                        @if ($analysis->transcript)
                            <button @click="editing = !editing" class="text-sm text-indigo-600 hover:underline"
                                    x-text="editing ? 'Renunță' : '✏️ Corectează'"></button>
                        @endif
                        <span class="text-xs font-semibold px-2 py-1 rounded-full
                                     {{ $analysis->status === 'failed' ? 'bg-red-100 text-red-700' : ($analysis->isProcessing() ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-700') }}"
                              x-text="label"></span>
                    </div>
                </div>

                @if ($analysis->isProcessing() && blank($analysis->transcript))
                    <div class="flex items-center gap-3 text-gray-600">
                        <svg class="animate-spin h-5 w-5" viewBox="0 0 24 24" fill="none">
                            <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" class="opacity-25"></circle>
                            <path d="M4 12a8 8 0 018-8" stroke="currentColor" stroke-width="4" class="opacity-75"></path>
                        </svg>
                        Transcrierea e în lucru. Pagina se actualizează singură.
                    </div>

                @elseif ($analysis->status === 'failed')
                    <div class="space-y-3">
                        <p class="text-red-700">Transcrierea nu a reușit.</p>
                        @if ($analysis->error_message)
                            <pre class="text-xs bg-red-50 text-red-800 p-3 rounded whitespace-pre-wrap">{{ $analysis->error_message }}</pre>
                        @endif
                        <form method="POST" action="{{ route('analyses.transcribe', $analysis) }}">
                            @csrf
                            <button class="px-4 py-2 rounded-lg bg-gray-900 text-white text-sm font-semibold">🔁 Încearcă din nou</button>
                        </form>
                    </div>

                @elseif ($analysis->transcript)
                    <div x-show="!editing" class="text-gray-800 leading-relaxed whitespace-pre-line">{{ $analysis->transcript }}</div>

                    <form x-show="editing" style="display: none" method="POST" action="{{ route('analyses.update', $analysis) }}" class="space-y-3">
                        @csrf
                        @method('PATCH')
                        <input type="text" name="title" value="{{ $analysis->title }}" maxlength="150"
                               class="w-full border-gray-300 rounded-lg">
                        <textarea name="transcript" rows="12"
                                  class="w-full border-gray-300 rounded-lg">{{ $analysis->transcript }}</textarea>
                        <button class="px-4 py-2 rounded-lg bg-green-600 text-white text-sm font-semibold">Salvează</button>
                    </form>

                @else
                    <form method="POST" action="{{ route('analyses.transcribe', $analysis) }}">
                        @csrf
                        <button class="px-4 py-2 rounded-lg bg-gray-900 text-white text-sm font-semibold">📝 Transcrie acum</button>
                    </form>
                @endif
            </div>

            {{-- Etapa 6: publicare pe profilul public --}}
            @php($me = auth()->user())
            <div class="bg-white rounded-2xl shadow p-6 space-y-3">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <div class="font-semibold text-gray-800">
                            {{ $analysis->is_public ? '🌍 Analiză publică' : '🔒 Analiză privată' }}
                        </div>
                        <div class="text-sm text-gray-500">
                            {{ $analysis->is_public ? 'Apare pe profilul tău public, cu înregistrarea vocii.' : 'O vezi doar tu.' }}
                        </div>
                    </div>
                    <form method="POST" action="{{ route('analyses.visibility', $analysis) }}">
                        @csrf
                        <button class="px-4 py-2 rounded-lg text-sm font-semibold {{ $analysis->is_public ? 'border border-gray-300 text-gray-700' : 'bg-indigo-600 text-white hover:bg-indigo-700' }}">
                            {{ $analysis->is_public ? '🔒 Fă-o privată' : '🌍 Publică' }}
                        </button>
                    </form>
                </div>

                @if (! $me->username)
                    <p class="text-sm text-yellow-800 bg-yellow-50 rounded p-2">
                        Ca să distribui analize, alege-ți întâi un nume de utilizator în
                        <a href="{{ route('scout.edit') }}" class="underline font-semibold">Profil scout</a>.
                    </p>
                @elseif ($analysis->is_public)
                    @if (! $me->profile_public)
                        <p class="text-sm text-yellow-800 bg-yellow-50 rounded p-2">
                            Profilul tău e încă privat, deci alții nu pot deschide linkul.
                            <a href="{{ route('scout.edit') }}" class="underline font-semibold">Activează profilul public</a>.
                        </p>
                    @endif
                    <a href="{{ route('scout.analysis', [$me->username, $analysis]) }}" target="_blank"
                       class="text-sm text-indigo-600 hover:underline">👁 Vezi pagina publică</a>
                    @include('scout._share', [
                        'shareUrl' => route('scout.analysis', [$me->username, $analysis]),
                        'shareText' => $analysis->title.' (analiză de '.$me->name.'):',
                    ])
                @endif
            </div>

            {{-- Ștergere --}}
            <form method="POST" action="{{ route('analyses.destroy', $analysis) }}"
                  onsubmit="return confirm('Sigur ștergi această analiză?')" class="text-right">
                @csrf
                @method('DELETE')
                <button class="text-sm text-red-600 hover:underline">Șterge analiza</button>
            </form>
        </div>
    </div>
</x-app-layout>
