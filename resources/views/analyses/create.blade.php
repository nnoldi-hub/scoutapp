<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">🎙 Înregistrează o analiză</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-xl mx-auto px-4 sm:px-6 lg:px-8">
            <div x-data="recorder(@js($player ? ['id' => $player->id, 'name' => $player->name, 'subtitle' => $player->subtitle()] : null))"
                 class="bg-white rounded-2xl shadow p-6 text-center space-y-6">

                {{-- Despre cine vorbește --}}
                <div class="text-left space-y-2">
                    <label class="block text-sm font-medium text-gray-700">⚽ Despre cine vorbești?</label>

                    {{-- Jucător ales --}}
                    <template x-if="player">
                        <div class="flex items-center justify-between bg-indigo-50 border border-indigo-200 rounded-lg p-3">
                            <div>
                                <div class="font-semibold text-indigo-900" x-text="player.name"></div>
                                <div class="text-sm text-indigo-700" x-text="player.subtitle"></div>
                            </div>
                            <button type="button" @click="clearPlayer()" :disabled="state === 'uploading'"
                                    class="text-sm text-indigo-700 hover:underline">Schimbă</button>
                        </div>
                    </template>

                    {{-- Căutare --}}
                    <template x-if="!player">
                        <div class="relative">
                            <input type="text" x-model="query" @input.debounce.300ms="search()"
                                   placeholder="Scrie numele jucătorului (ex: Musiala)"
                                   class="w-full border-gray-300 rounded-lg focus:ring-red-500 focus:border-red-500">

                            <div x-show="query.length >= 2" class="absolute z-10 left-0 right-0 mt-1 bg-white border rounded-lg shadow-lg overflow-hidden">
                                <template x-for="p in results" :key="p.id">
                                    <button type="button" @click="selectPlayer(p)" class="block w-full text-left px-3 py-2 hover:bg-gray-50">
                                        <div class="font-medium text-gray-900" x-text="p.name"></div>
                                        <div class="text-xs text-gray-500" x-text="p.subtitle"></div>
                                    </button>
                                </template>
                                <button type="button" @click="quickAdd()" :disabled="adding"
                                        class="block w-full text-left px-3 py-2 bg-gray-50 hover:bg-gray-100 text-indigo-700 font-medium border-t">
                                    ➕ Adaugă „<span x-text="query"></span>” ca jucător nou
                                </button>
                            </div>
                        </div>
                    </template>
                    <p class="text-xs text-gray-500">Poți și sări peste: alegi jucătorul mai târziu, de pe pagina analizei.</p>
                </div>

                <div>
                    <input type="text" x-model="title" maxlength="150"
                           placeholder="Titlu (opțional, ex: De ce va fi Musiala Balonul de Aur)"
                           class="w-full border-gray-300 rounded-lg focus:ring-red-500 focus:border-red-500">
                </div>

                {{-- Cronometru --}}
                <div class="text-5xl font-mono font-bold"
                     :class="state === 'recording' ? 'text-red-600' : 'text-gray-800'"
                     x-text="timeLabel"></div>
                <div class="text-sm text-gray-500">Maxim 10 minute</div>

                {{-- Start --}}
                <template x-if="state === 'idle'">
                    <button @click="start()"
                            class="w-32 h-32 rounded-full bg-red-600 hover:bg-red-700 text-white text-xl font-bold shadow-lg mx-auto">
                        REC
                    </button>
                </template>

                {{-- Stop --}}
                <template x-if="state === 'recording'">
                    <button @click="stop()"
                            class="w-32 h-32 rounded-full bg-gray-900 text-white text-xl font-bold shadow-lg mx-auto animate-pulse">
                        STOP
                    </button>
                </template>

                {{-- Ascultă + salvează --}}
                <template x-if="state === 'recorded' || state === 'uploading'">
                    <div class="space-y-4">
                        <audio :src="audioUrl" controls class="w-full"></audio>
                        <div class="flex gap-3 justify-center">
                            <button @click="reset()" :disabled="state === 'uploading'"
                                    class="px-5 py-3 rounded-lg border border-gray-300 text-gray-700 font-semibold disabled:opacity-50">
                                Reînregistrează
                            </button>
                            <button @click="upload()" :disabled="state === 'uploading'"
                                    class="px-5 py-3 rounded-lg bg-green-600 hover:bg-green-700 text-white font-semibold disabled:opacity-50">
                                <span x-show="state === 'recorded'">✅ Salvează analiza</span>
                                <span x-show="state === 'uploading'">Se salvează…</span>
                            </button>
                        </div>
                    </div>
                </template>

                <p x-show="error" x-text="error" class="text-red-600 text-sm"></p>
            </div>
        </div>
    </div>

    <script>
        function recorder(initialPlayer) {
            return {
                player: initialPlayer,
                query: '',
                results: [],
                adding: false,
                state: 'idle', // idle | recording | recorded | uploading
                seconds: 0,
                maxSeconds: 600,
                timer: null,
                mediaRecorder: null,
                chunks: [],
                blob: null,
                audioUrl: null,
                title: '',
                error: '',

                get timeLabel() {
                    const m = Math.floor(this.seconds / 60);
                    const s = this.seconds % 60;
                    return String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');
                },

                async search() {
                    if (this.query.trim().length < 2) { this.results = []; return; }
                    const url = @js(route('players.search')) + '?q=' + encodeURIComponent(this.query.trim());
                    const res = await fetch(url, { headers: { Accept: 'application/json' } });
                    if (res.ok) this.results = await res.json();
                },

                selectPlayer(p) {
                    this.player = p;
                    this.query = '';
                    this.results = [];
                },

                clearPlayer() {
                    this.player = null;
                },

                async quickAdd() {
                    const name = this.query.trim();
                    if (name.length < 2) return;
                    this.adding = true;
                    this.error = '';
                    try {
                        const res = await fetch(@js(route('players.store')), {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                'Accept': 'application/json',
                                'Content-Type': 'application/json',
                            },
                            body: JSON.stringify({ name }),
                        });
                        const data = await res.json();
                        if (!res.ok) { this.error = data.message || 'Nu am putut adăuga jucătorul.'; return; }
                        this.selectPlayer(data);
                    } finally {
                        this.adding = false;
                    }
                },

                pickMimeType() {
                    const types = ['audio/webm;codecs=opus', 'audio/webm', 'audio/mp4', 'audio/ogg;codecs=opus'];
                    return types.find(t => MediaRecorder.isTypeSupported(t)) || '';
                },

                async start() {
                    this.error = '';
                    if (!navigator.mediaDevices || !window.MediaRecorder) {
                        this.error = 'Browserul nu permite accesul la microfon. Deschide aplicația pe https:// sau pe http://127.0.0.1.';
                        return;
                    }
                    try {
                        const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
                        const mimeType = this.pickMimeType();
                        const options = { audioBitsPerSecond: 64000 };
                        if (mimeType) options.mimeType = mimeType;

                        this.mediaRecorder = new MediaRecorder(stream, options);
                        this.chunks = [];
                        this.mediaRecorder.ondataavailable = e => { if (e.data.size > 0) this.chunks.push(e.data); };
                        this.mediaRecorder.onstop = () => {
                            stream.getTracks().forEach(t => t.stop());
                            const type = this.mediaRecorder.mimeType || mimeType || 'audio/webm';
                            this.blob = new Blob(this.chunks, { type });
                            this.audioUrl = URL.createObjectURL(this.blob);
                            this.state = 'recorded';
                        };

                        this.mediaRecorder.start(1000);
                        this.seconds = 0;
                        this.state = 'recording';
                        this.timer = setInterval(() => {
                            this.seconds++;
                            if (this.seconds >= this.maxSeconds) this.stop();
                        }, 1000);
                    } catch (e) {
                        this.error = 'Nu am acces la microfon: ' + e.message;
                    }
                },

                stop() {
                    clearInterval(this.timer);
                    if (this.mediaRecorder && this.mediaRecorder.state !== 'inactive') {
                        this.mediaRecorder.stop();
                    }
                },

                reset() {
                    if (this.audioUrl) URL.revokeObjectURL(this.audioUrl);
                    this.blob = null;
                    this.audioUrl = null;
                    this.seconds = 0;
                    this.error = '';
                    this.state = 'idle';
                },

                async upload() {
                    this.state = 'uploading';
                    this.error = '';

                    const ext = this.blob.type.includes('mp4') ? 'mp4' : (this.blob.type.includes('ogg') ? 'ogg' : 'webm');
                    const form = new FormData();
                    form.append('audio', this.blob, 'analiza.' + ext);
                    form.append('title', this.title);
                    form.append('player_id', this.player ? this.player.id : '');
                    form.append('duration_seconds', this.seconds);

                    try {
                        const res = await fetch(@js(route('analyses.store')), {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                'Accept': 'application/json',
                            },
                            body: form,
                        });

                        if (res.status === 413) {
                            this.error = 'Fișierul e prea mare pentru server. Mărește post_max_size în php.ini.';
                            this.state = 'recorded';
                            return;
                        }

                        const data = await res.json();
                        if (!res.ok) {
                            this.error = data.message || 'Eroare la salvare.';
                            this.state = 'recorded';
                            return;
                        }

                        window.location = data.redirect;
                    } catch (e) {
                        this.error = 'Eroare: ' + e.message;
                        this.state = 'recorded';
                    }
                },
            };
        }
    </script>
</x-app-layout>
