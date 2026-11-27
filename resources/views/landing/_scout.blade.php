{{-- Pagina principală, varianta „scout prezentat” (ex. David). Datele vin din LandingController. --}}
@php
    $firstName = \Illuminate\Support\Str::of($scout->name)->explode(' ')->first();
    $initials = collect(preg_split('/\s+/', trim($scout->name)))->filter()->take(2)
        ->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('');
    $profileUrl = route('scout.show', $scout->username);
@endphp

{{-- ================= Hero: cine e scoutul ================= --}}
<section id="despre" class="relative overflow-hidden bg-gradient-to-b from-green-900 via-green-800 to-green-700 text-white">
    <div class="absolute inset-0 opacity-10 pointer-events-none" aria-hidden="true">
        <div class="absolute left-1/2 top-0 bottom-0 w-px bg-white"></div>
        <div class="absolute left-1/2 top-1/2 w-72 h-72 -translate-x-1/2 -translate-y-1/2 rounded-full border-2 border-white"></div>
        <div class="absolute inset-6 border-2 border-white rounded"></div>
    </div>

    <div class="relative max-w-6xl mx-auto px-5 pt-32 pb-20 lg:pt-40 lg:pb-28 grid lg:grid-cols-5 gap-12 items-center">
        <div class="lg:col-span-3">
            <span class="inline-block bg-white/10 border border-white/20 rounded-full px-3 py-1 text-sm text-green-100 mb-6">
                🔎 Tânăr scout de fotbal
            </span>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold leading-tight tracking-tight">
                Salut, sunt <span class="text-yellow-300">{{ $firstName }}</span>.<br>
                Analizez jucători.
            </h1>

            @if ($scout->bio)
                <p class="mt-6 text-lg sm:text-xl text-green-50 max-w-2xl leading-relaxed whitespace-pre-line">{{ $scout->bio }}</p>
            @else
                <p class="mt-6 text-lg sm:text-xl text-green-50 max-w-2xl leading-relaxed">
                    Urmăresc meciuri, studiez jucători și spun ce văd: puncte forte, puncte slabe, comparații și
                    predicții despre cât de departe pot ajunge. Fiecare analiză e înregistrată cu vocea mea și transformată în raport.
                </p>
            @endif

            <div class="mt-8 flex flex-col sm:flex-row gap-3">
                <a href="#rapoarte" class="text-center bg-yellow-300 hover:bg-yellow-200 text-gray-900 font-bold text-lg px-7 py-4 rounded-xl shadow-lg">
                    📋 Vezi rapoartele
                </a>
                <a href="#acces" class="text-center border-2 border-white/40 hover:bg-white/10 font-semibold text-lg px-7 py-4 rounded-xl">
                    🔐 Cere acces la evaluări
                </a>
            </div>
        </div>

        {{-- Card cu statistici --}}
        <div class="lg:col-span-2">
            <div class="bg-white text-gray-900 rounded-3xl shadow-2xl p-6">
                <div class="flex items-center gap-4">
                    <div class="w-20 h-20 rounded-full bg-gray-900 text-white text-2xl font-bold flex items-center justify-center shrink-0">{{ $initials }}</div>
                    <div>
                        <div class="text-xl font-bold">{{ $scout->name }}</div>
                        <div class="text-gray-500">{{ '@'.$scout->username }} · scout</div>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3 mt-6 text-center">
                    <div class="bg-gray-50 rounded-xl p-4">
                        <div class="text-3xl font-extrabold">{{ $publicCount + $privateCount }}</div>
                        <div class="text-xs text-gray-500">analize înregistrate</div>
                    </div>
                    <div class="bg-gray-50 rounded-xl p-4">
                        <div class="text-3xl font-extrabold">{{ $playersCount }}</div>
                        <div class="text-xs text-gray-500">jucători evaluați</div>
                    </div>
                    <div class="bg-gray-50 rounded-xl p-4">
                        <div class="text-3xl font-extrabold">{{ $stats['total'] }}</div>
                        <div class="text-xs text-gray-500">predicții făcute</div>
                    </div>
                    <div class="bg-gray-900 text-white rounded-xl p-4">
                        <div class="text-3xl font-extrabold">{{ $stats['accuracy'] !== null ? $stats['accuracy'].'%' : '—' }}</div>
                        <div class="text-xs text-gray-300">predicții confirmate</div>
                    </div>
                </div>
                @if ($privateCount > 0)
                    <a href="#acces" class="block mt-4 text-center text-sm bg-indigo-50 text-indigo-800 rounded-xl p-3 hover:bg-indigo-100">
                        🔐 <strong>{{ $privateCount }}</strong> {{ $privateCount === 1 ? 'evaluare privată disponibilă' : 'evaluări private disponibile' }} la cerere
                    </a>
                @endif
            </div>
        </div>
    </div>
</section>

{{-- ================= Cum citești un raport ================= --}}
<section id="cum-citesti" class="py-20 lg:py-28">
    <div class="max-w-6xl mx-auto px-5">
        <div class="text-center max-w-2xl mx-auto">
            <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Cum citești rapoartele mele</h2>
            <p class="mt-4 text-lg text-gray-600">
                Fiecare raport pornește de la o analiză vorbită de 2–5 minute. Din ea rezultă un raport cu aceleași secțiuni de fiecare dată,
                ca să poți compara ușor jucătorii între ei.
            </p>
        </div>

        <div class="mt-14 grid lg:grid-cols-2 gap-10 items-start">
            {{-- Explicații --}}
            <div class="space-y-4">
                @foreach ([
                    ['⏱', 'Rezumat de 30 de secunde', 'Concluzia pe scurt: ce fel de jucător e și de ce merită urmărit. Dacă ai timp puțin, citește doar asta.'],
                    ['📈', 'Potențial, notă din 10', 'Cât de departe cred că poate ajunge jucătorul, cu o propoziție despre motiv. Nu e o notă pentru forma de acum.'],
                    ['💪', 'Puncte forte și puncte slabe', 'Verde înseamnă calitățile pe care se poate construi, roșu ce trebuie îmbunătățit. Scurt și concret.'],
                    ['🔁', 'Seamănă cu…', 'Jucători cunoscuți cu un stil asemănător, ca să-ți faci repede o imagine.'],
                    ['🔮', 'Predicții cu termen', 'Ce cred că se va întâmpla și până când. Fiecare se verifică la termen, iar rezultatul intră în procentul de predicții confirmate.'],
                    ['🎧', 'Analiza audio originală', 'Argumentația completă, cu vocea mea. Se poate asculta la 1.5x sau 2x, de exemplu pe drum.'],
                ] as [$icon, $title, $text])
                    <div class="flex gap-4 rounded-2xl border border-gray-200 p-5">
                        <div class="text-3xl shrink-0">{{ $icon }}</div>
                        <div>
                            <h3 class="font-bold">{{ $title }}</h3>
                            <p class="mt-1 text-sm text-gray-600 leading-relaxed">{{ $text }}</p>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Exemplu adnotat --}}
            <div class="lg:sticky lg:top-8">
                <div class="text-sm font-semibold text-gray-500 mb-2 text-center">Așa arată un raport <span class="font-normal">(exemplu)</span></div>
                <div class="bg-white rounded-3xl shadow-2xl ring-1 ring-gray-100 p-6 space-y-5">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-full bg-indigo-100 text-indigo-700 font-bold flex items-center justify-center">AP</div>
                        <div>
                            <div class="font-bold">Andrei P. <span class="text-xs font-normal text-gray-400">(jucător fictiv)</span></div>
                            <div class="text-sm text-gray-500">Extremă stânga · 17 ani</div>
                        </div>
                    </div>
                    <div>
                        <div class="text-xs uppercase tracking-wide text-gray-400 mb-1">⏱ Rezumat · 30 secunde</div>
                        <p class="text-gray-800">Rapid, curajos în unu la unu și cu centrări foarte bune. Trebuie să lucreze la jocul fără minge și la duelurile aeriene.</p>
                    </div>
                    <div>
                        <div class="flex justify-between text-sm mb-1"><span class="font-medium">📈 Potențial</span><span class="font-bold">8.4<span class="text-gray-400">/10</span></span></div>
                        <div class="h-2.5 bg-gray-100 rounded-full overflow-hidden"><div class="h-full w-[84%] bg-gradient-to-r from-yellow-400 to-green-500"></div></div>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <span class="px-3 py-1 rounded-full bg-green-100 text-green-800 text-sm">accelerație</span>
                        <span class="px-3 py-1 rounded-full bg-green-100 text-green-800 text-sm">dribling</span>
                        <span class="px-3 py-1 rounded-full bg-green-100 text-green-800 text-sm">centrări</span>
                        <span class="px-3 py-1 rounded-full bg-red-100 text-red-800 text-sm">joc aerian</span>
                    </div>
                    <p class="text-sm"><strong>🔁 Seamănă cu:</strong> <span class="text-gray-600">o extremă rapidă, de tip „unu la unu”</span></p>
                    <div class="bg-indigo-50 rounded-xl p-3 text-sm text-indigo-900">🔮 „Va debuta în prima ligă până în 2028.”</div>
                    <div class="flex items-center gap-3 bg-gray-50 rounded-xl p-3">
                        <div class="w-9 h-9 rounded-full bg-gray-900 text-white flex items-center justify-center text-xs">▶</div>
                        <div class="flex-1 h-2 bg-gray-200 rounded-full overflow-hidden"><div class="h-full w-1/3 bg-gray-900"></div></div>
                        <span class="text-xs text-gray-500">🎧 3:40</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ================= Rapoarte publice ================= --}}
<section id="rapoarte" class="py-20 lg:py-28 bg-gray-50">
    <div class="max-w-6xl mx-auto px-5">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
            <div>
                <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Rapoarte publice</h2>
                <p class="mt-2 text-lg text-gray-600">Pe acestea le poate citi și asculta oricine.</p>
            </div>
            <a href="{{ $profileUrl }}" class="text-indigo-600 font-semibold hover:underline">Toate rapoartele →</a>
        </div>

        <div class="mt-10 grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @forelse ($reports as $analysis)
                <a href="{{ route('scout.analysis', [$scout->username, $analysis]) }}"
                   class="flex flex-col bg-white rounded-2xl border border-gray-200 p-6 hover:shadow-lg transition">
                    <div class="text-sm text-gray-500">
                        @if ($analysis->player) ⚽ {{ $analysis->player->name }} · @endif
                        {{ $analysis->created_at->format('d.m.Y') }}
                    </div>
                    <div class="mt-2 font-bold text-lg">{{ $analysis->title }}</div>
                    @if ($analysis->summary)
                        <p class="mt-2 text-sm text-gray-600 leading-relaxed flex-1">{{ \Illuminate\Support\Str::limit($analysis->summary, 170) }}</p>
                    @endif
                    <div class="mt-4 flex items-center justify-between text-sm">
                        @if (data_get($analysis->ai_data, 'potential'))
                            <span class="font-semibold px-2 py-0.5 rounded-full bg-green-100 text-green-800">
                                Potențial {{ number_format(data_get($analysis->ai_data, 'potential'), 1) }}/10
                            </span>
                        @else
                            <span></span>
                        @endif
                        <span class="text-gray-500">🎧 {{ $analysis->durationLabel() }}</span>
                    </div>
                </a>
            @empty
                <div class="sm:col-span-2 lg:col-span-3 bg-white rounded-2xl border border-dashed border-gray-300 p-10 text-center text-gray-500">
                    Primele rapoare publice apar aici în curând.
                </div>
            @endforelse
        </div>
    </div>
</section>

{{-- ================= Predicții ================= --}}
@if ($predictions->isNotEmpty())
    <section class="py-20 lg:py-28">
        <div class="max-w-4xl mx-auto px-5">
            <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-center">Istoricul predicțiilor</h2>
            <p class="mt-3 text-lg text-gray-600 text-center">
                Nu se șterge nimic: și cele ratate rămân aici.
                @if ($stats['accuracy'] !== null)
                    Până acum: <strong>{{ $stats['confirmed'] }}</strong> confirmate din <strong>{{ $stats['confirmed'] + $stats['failed'] }}</strong> verificate.
                @endif
            </p>
            <div class="mt-10 bg-white rounded-2xl border border-gray-200 divide-y">
                @foreach ($predictions as $prediction)
                    <div class="p-5 flex items-start justify-between gap-4">
                        <div>
                            <p class="font-medium">„{{ $prediction->statement }}”</p>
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
    </section>
@endif

{{-- ================= Cere acces ================= --}}
<section id="acces" class="py-20 lg:py-28 bg-gray-900 text-white">
    <div class="max-w-6xl mx-auto px-5 grid lg:grid-cols-2 gap-12">
        <div>
            <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Cere acces la evaluări</h2>
            <p class="mt-4 text-lg text-gray-300 leading-relaxed">
                Unele evaluări nu sunt publice: rapoarte complete despre jucători tineri, liste de talente urmărite
                sau analize făcute la cerere. Dacă reprezinți un club, o academie sau ești antrenor, agent ori
                jurnalist, completează formularul.
            </p>
            <ul class="mt-8 space-y-4 text-gray-200">
                <li class="flex gap-3"><span>📋</span><span><strong>Rapoarte private</strong> despre jucătorii care te interesează</span></li>
                <li class="flex gap-3"><span>🎯</span><span><strong>Analize la cerere</strong>: un jucător, o poziție sau un campionat anume</span></li>
                <li class="flex gap-3"><span>🎧</span><span><strong>Audio complet și transcriere</strong> pentru fiecare evaluare</span></li>
            </ul>
            <p class="mt-8 text-sm text-gray-400">
                Fiecare cerere e citită personal, iar răspunsul vine pe emailul pe care îl lași în formular.
                Rapoartele complete și analizele la cerere se oferă contra cost; detaliile le primești în răspuns.
            </p>
        </div>

        <div class="bg-white text-gray-900 rounded-3xl p-6 sm:p-8 shadow-2xl">
            @if (session('access_sent'))
                <div class="text-center py-10">
                    <div class="text-5xl">✅</div>
                    <h3 class="mt-4 text-2xl font-bold">Mulțumim! Cererea a fost trimisă.</h3>
                    <p class="mt-2 text-gray-600">Vei primi un răspuns pe email în câteva zile.</p>
                </div>
            @else
                <form method="POST" action="{{ route('access-requests.store') }}" class="space-y-4">
                    @csrf
                    <input type="hidden" name="scout" value="{{ $scout->username }}">
                    {{-- Capcană pentru roboți (ascunsă) --}}
                    <div class="hidden" aria-hidden="true">
                        <input type="text" name="website" tabindex="-1" autocomplete="off">
                    </div>

                    @if ($errors->any())
                        <div class="bg-red-50 text-red-800 border border-red-200 rounded-lg p-3 text-sm">{{ $errors->first() }}</div>
                    @endif

                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nume *</label>
                            <input type="text" name="name" value="{{ old('name') }}" required maxlength="100" class="w-full border-gray-300 rounded-lg">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email *</label>
                            <input type="email" name="email" value="{{ old('email') }}" required maxlength="150" class="w-full border-gray-300 rounded-lg">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Sunt *</label>
                            <select name="role" required class="w-full border-gray-300 rounded-lg">
                                <option value="">— alege —</option>
                                @foreach (\App\Models\AccessRequest::ROLES as $value => $label)
                                    <option value="{{ $value }}" @selected(old('role') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Club / organizație</label>
                            <input type="text" name="organization" value="{{ old('organization') }}" maxlength="150" class="w-full border-gray-300 rounded-lg">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Jucător, poziție sau campionat de interes</label>
                        <input type="text" name="player_interest" value="{{ old('player_interest') }}" maxlength="200"
                               placeholder="ex: mijlocași U19 din Liga 1" class="w-full border-gray-300 rounded-lg">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Mesaj *</label>
                        <textarea name="message" rows="4" required minlength="10" maxlength="2000"
                                  placeholder="Ce informații te interesează și la ce le vei folosi?"
                                  class="w-full border-gray-300 rounded-lg">{{ old('message') }}</textarea>
                    </div>
                    <label class="flex items-start gap-2 text-sm text-gray-600">
                        <input type="checkbox" name="consent" value="1" required class="mt-0.5 rounded border-gray-300" @checked(old('consent'))>
                        <span>Sunt de acord ca numele și emailul meu să fie folosite doar pentru a-mi răspunde la această cerere.</span>
                    </label>
                    <button class="w-full bg-yellow-300 hover:bg-yellow-200 text-gray-900 font-bold text-lg py-4 rounded-xl">
                        Trimite cererea
                    </button>
                </form>
            @endif
        </div>
    </div>
</section>

{{-- ================= Despre platformă (doar dacă înregistrarea e deschisă) ================= --}}
@if (config('scouting.registration_open'))
<section class="py-16">
    <div class="max-w-4xl mx-auto px-5 text-center">
        <h2 class="text-2xl font-extrabold">Ești și tu pasionat de fotbal?</h2>
        <p class="mt-3 text-gray-600">
            Pe ScoutPro îți înregistrezi analizele cu vocea, iar AI-ul le transformă în rapoarte. Gratuit, din browserul telefonului.
        </p>
        <a href="{{ auth()->check() ? route('dashboard') : route('register') }}"
           class="inline-block mt-6 bg-gray-900 hover:bg-gray-800 text-white font-semibold px-6 py-3 rounded-xl">
            {{ auth()->check() ? 'Aplicația mea →' : 'Devino și tu scout →' }}
        </a>
    </div>
</section>
@endif
