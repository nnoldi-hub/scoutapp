{{-- Varianta generală a paginii (când nu e setat un scout prezentat) --}}
    {{-- ================= Hero ================= --}}
    <section class="relative overflow-hidden bg-gradient-to-b from-green-900 via-green-800 to-green-700 text-white">
        {{-- Liniile terenului --}}
        <div class="absolute inset-0 opacity-10 pointer-events-none" aria-hidden="true">
            <div class="absolute left-1/2 top-0 bottom-0 w-px bg-white"></div>
            <div class="absolute left-1/2 top-1/2 w-72 h-72 -translate-x-1/2 -translate-y-1/2 rounded-full border-2 border-white"></div>
            <div class="absolute inset-6 border-2 border-white rounded"></div>
        </div>

        <div class="relative max-w-6xl mx-auto px-5 pt-32 pb-20 lg:pt-40 lg:pb-28 grid lg:grid-cols-2 gap-12 items-center">
            <div>
                <span class="inline-block bg-white/10 border border-white/20 rounded-full px-3 py-1 text-sm text-green-100 mb-6">
                    🎙 Scouting cu vocea, nu cu formulare
                </span>
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold leading-tight tracking-tight">
                    Vorbește despre fotbal.<br>
                    <span class="text-yellow-300">AI-ul face restul.</span>
                </h1>
                <p class="mt-6 text-lg sm:text-xl text-green-50 max-w-xl leading-relaxed">
                    Apeși REC și spui tot ce vezi la un jucător. ScoutPro transcrie, scoate punctele forte și slabe,
                    găsește comparațiile și îți urmărește predicțiile. Din pasiune devine un CV de scout.
                </p>
                <div class="mt-8 flex flex-col sm:flex-row gap-3">
                    @auth
                        <a href="{{ route('analyses.create') }}" class="text-center bg-yellow-300 hover:bg-yellow-200 text-gray-900 font-bold text-lg px-7 py-4 rounded-xl shadow-lg">
                            🎙 Înregistrează o analiză
                        </a>
                    @elseif (config('scouting.registration_open'))
                        <a href="{{ route('register') }}" class="text-center bg-yellow-300 hover:bg-yellow-200 text-gray-900 font-bold text-lg px-7 py-4 rounded-xl shadow-lg">
                            Devino scout, gratuit
                        </a>
                    @endauth
                    <a href="#cum-functioneaza" class="text-center border-2 border-white/40 hover:bg-white/10 font-semibold text-lg px-7 py-4 rounded-xl">
                        Vezi cum funcționează
                    </a>
                </div>
                <p class="mt-4 text-sm text-green-200">Fără să scrii nimic. Merge direct din browserul telefonului.</p>
            </div>

            {{-- Exemplu de raport --}}
            <div class="relative">
                <div class="absolute -inset-4 bg-yellow-300/20 blur-3xl rounded-full" aria-hidden="true"></div>
                <div class="relative bg-white text-gray-900 rounded-3xl shadow-2xl p-6 space-y-5">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-full bg-indigo-100 text-indigo-700 font-bold flex items-center justify-center">AP</div>
                            <div>
                                <div class="font-bold">Andrei P. <span class="text-xs font-normal text-gray-400">(exemplu)</span></div>
                                <div class="text-sm text-gray-500">Extremă stânga · 17 ani</div>
                            </div>
                        </div>
                        <span class="text-xs font-semibold px-2 py-1 rounded-full bg-green-100 text-green-700">🤖 AI Scout</span>
                    </div>

                    <div class="flex items-center gap-3 bg-gray-50 rounded-xl p-3">
                        <div class="w-10 h-10 rounded-full bg-gray-900 text-white flex items-center justify-center text-sm">▶</div>
                        <div class="flex-1 h-2 bg-gray-200 rounded-full overflow-hidden"><div class="h-full w-1/3 bg-gray-900"></div></div>
                        <span class="text-xs text-gray-500">1:12 / 3:40</span>
                    </div>

                    <p class="text-gray-700 leading-relaxed">
                        „Rapid, curajos în unu la unu și cu centrări foarte bune. Trebuie să lucreze la jocul fără minge
                        și la duelurile aeriene.”
                    </p>

                    <div>
                        <div class="flex justify-between text-sm mb-1"><span class="font-medium">Potențial</span><span class="font-bold">8.4<span class="text-gray-400">/10</span></span></div>
                        <div class="h-2.5 bg-gray-100 rounded-full overflow-hidden"><div class="h-full w-[84%] bg-gradient-to-r from-yellow-400 to-green-500"></div></div>
                    </div>

                    <div class="flex flex-wrap gap-2">
                        <span class="px-3 py-1 rounded-full bg-green-100 text-green-800 text-sm">accelerație</span>
                        <span class="px-3 py-1 rounded-full bg-green-100 text-green-800 text-sm">dribling</span>
                        <span class="px-3 py-1 rounded-full bg-green-100 text-green-800 text-sm">centrări</span>
                        <span class="px-3 py-1 rounded-full bg-red-100 text-red-800 text-sm">joc aerian</span>
                    </div>

                    <div class="bg-indigo-50 rounded-xl p-3 text-sm text-indigo-900">
                        🔮 „Va debuta în prima ligă până în 2028.”
                        <span class="block text-xs text-indigo-600 mt-1">Predicție urmărită · se verifică la termen</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= Cum funcționează ================= --}}
    <section id="cum-functioneaza" class="py-20 lg:py-28">
        <div class="max-w-6xl mx-auto px-5">
            <div class="text-center max-w-2xl mx-auto">
                <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight">De la vorbă la raport în 2 minute</h2>
                <p class="mt-4 text-lg text-gray-600">Tu faci partea frumoasă: vorbești despre fotbal. Restul e automat.</p>
            </div>

            <div class="mt-14 grid md:grid-cols-3 gap-6">
                @foreach ([
                    ['🎙', '1. Apeși REC', 'Alegi jucătorul și vorbești liber 2–5 minute: ce face bine, ce-i lipsește, cu cine seamănă, unde l-ai vedea peste trei ani.'],
                    ['📝', '2. Se transcrie singur', 'În câteva zeci de secunde vocea ta devine text. Numele de jucători și cluburi se corectează automat.'],
                    ['🤖', '3. AI Scout face raportul', 'Rezumat de 30 de secunde, puncte forte și slabe, comparații, potențial notat și predicțiile tale, extrase separat.'],
                ] as [$icon, $title, $text])
                    <div class="rounded-3xl border border-gray-200 p-8 hover:shadow-lg transition">
                        <div class="text-4xl">{{ $icon }}</div>
                        <h3 class="mt-4 text-xl font-bold">{{ $title }}</h3>
                        <p class="mt-2 text-gray-600 leading-relaxed">{{ $text }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ================= Funcții ================= --}}
    <section class="py-20 lg:py-28 bg-gray-50">
        <div class="max-w-6xl mx-auto px-5">
            <div class="text-center max-w-2xl mx-auto">
                <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Reputația ta de scout, construită zi de zi</h2>
                <p class="mt-4 text-lg text-gray-600">Fiecare analiză și fiecare predicție confirmată se adună în profilul tău.</p>
            </div>

            <div class="mt-14 grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach ([
                    ['🔮', 'Predicții urmărite', 'Spui „va ajunge în Premier League”, iar aplicația ține minte. La termen marchezi dacă s-a adeverit și îți crește precizia.'],
                    ['🪪', 'Profil public', 'O pagină a ta, /scout/numele-tău, cu analizele alese și procentul de predicții confirmate. Gata de trimis.'],
                    ['⚽', 'Fișa jucătorului', 'Toate analizele despre un jucător, într-un singur loc: potențial mediu, puncte forte frecvente, comparații.'],
                    ['🎧', 'Ascultă sau citește', 'Rezumat scurt pentru cei grăbiți, text complet pentru curioși și vocea ta, la 1x, 1.5x sau 2x, pentru pasionați.'],
                ] as [$icon, $title, $text])
                    <div class="bg-white rounded-2xl p-6 shadow-sm">
                        <div class="text-3xl">{{ $icon }}</div>
                        <h3 class="mt-3 font-bold text-lg">{{ $title }}</h3>
                        <p class="mt-2 text-sm text-gray-600 leading-relaxed">{{ $text }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ================= Analize recente (apare doar când există) ================= --}}
    @if ($recent->isNotEmpty())
        <section class="py-20 lg:py-28">
            <div class="max-w-6xl mx-auto px-5">
                <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-center">Ultimele analize ale scouterilor</h2>
                <div class="mt-12 grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach ($recent as $analysis)
                        <a href="{{ route('scout.analysis', [$analysis->user->username, $analysis]) }}"
                           class="block rounded-2xl border border-gray-200 p-6 hover:shadow-lg transition">
                            <div class="text-sm text-gray-500">
                                @if ($analysis->player) ⚽ {{ $analysis->player->name }} · @endif
                                🎙 {{ $analysis->durationLabel() }}
                            </div>
                            <div class="mt-2 font-bold text-lg">{{ $analysis->title }}</div>
                            <p class="mt-2 text-sm text-gray-600 leading-relaxed">{{ \Illuminate\Support\Str::limit($analysis->summary, 160) }}</p>
                            <div class="mt-4 text-sm font-semibold text-indigo-600">de {{ $analysis->user->name }} →</div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ================= Întrebări ================= --}}
    <section id="intrebari" class="py-20 lg:py-28 {{ $recent->isNotEmpty() ? 'bg-gray-50' : '' }}">
        <div class="max-w-3xl mx-auto px-5">
            <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-center">Întrebări frecvente</h2>
            <div class="mt-10 space-y-3">
                @foreach ([
                    ['Costă ceva?', 'Nu. În perioada de lansare ScoutPro e gratuit.'],
                    ['Trebuie să scriu rapoarte?', 'Nu. Vorbești, iar textul și raportul apar singure. Poți corecta transcrierea dacă vrei, dar nu e obligatoriu.'],
                    ['Cine îmi vede analizele?', 'Doar tu, la început. Tu alegi ce publici pe profilul tău public, analiză cu analiză.'],
                    ['Îmi trebuie o aplicație?', 'Nu. Merge din browserul telefonului sau al calculatorului. Ai nevoie doar de microfon.'],
                    ['AI-ul inventează lucruri despre jucători?', 'Nu ar trebui. Raportul rezumă doar ce ai spus tu, iar opinia rămâne a ta.'],
                    ['Am sub 16 ani. Pot folosi aplicația?', 'Da, cu acordul unui părinte, mai ales înainte să faci profilul public.'],
                ] as [$question, $answer])
                    <details class="group bg-white rounded-2xl border border-gray-200 p-5 open:shadow-sm">
                        <summary class="flex justify-between items-center cursor-pointer font-semibold list-none">
                            {{ $question }}
                            <span class="text-gray-400 group-open:rotate-45 transition text-xl leading-none">+</span>
                        </summary>
                        <p class="mt-3 text-gray-600 leading-relaxed">{{ $answer }}</p>
                    </details>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ================= Îndemn final ================= --}}
    <section class="bg-gray-900 text-white">
        <div class="max-w-4xl mx-auto px-5 py-20 text-center">
            <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Ai ochi pentru talent?</h2>
            <p class="mt-4 text-lg text-gray-300">Demonstrează-l. Fiecare predicție confirmată rămâne în profilul tău.</p>
            @if (auth()->check() || config('scouting.registration_open'))
                <a href="{{ auth()->check() ? route('analyses.create') : route('register') }}"
                   class="inline-block mt-8 bg-yellow-300 hover:bg-yellow-200 text-gray-900 font-bold text-lg px-8 py-4 rounded-xl">
                    {{ auth()->check() ? '🎙 Înregistrează o analiză' : 'Începe acum, gratuit' }}
                </a>
            @endif
        </div>
    </section>

