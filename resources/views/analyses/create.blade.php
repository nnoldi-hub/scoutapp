<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">🎙 Înregistrează o analiză</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-xl mx-auto px-4 sm:px-6 lg:px-8">
            <div x-data="recorder()" class="bg-white rounded-2xl shadow p-6 text-center space-y-6">

                <div>
                    <input type="text" x-model="title" maxlength="150"
                           placeholder="Despre cine vorbești? (ex: Jamal Musiala)"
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
        function recorder() {
            return {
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
