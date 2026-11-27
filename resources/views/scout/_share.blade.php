{{-- Butoane de distribuire. Variabile: $shareUrl, $shareText --}}
<div x-data="{
        copied: false,
        url: @js($shareUrl),
        text: @js($shareText),
        async copy() {
            try { await navigator.clipboard.writeText(this.url); }
            catch (e) { window.prompt('Copiază linkul:', this.url); return; }
            this.copied = true;
            setTimeout(() => this.copied = false, 2000);
        },
        async nativeShare() {
            try { await navigator.share({ title: this.text, url: this.url }); } catch (e) {}
        }
     }"
     class="flex flex-wrap gap-2">
    <a :href="'https://wa.me/?text=' + encodeURIComponent(text + ' ' + url)" target="_blank" rel="noopener"
       class="px-3 py-2 rounded-lg bg-green-600 hover:bg-green-700 text-white text-sm font-semibold">
        WhatsApp
    </a>
    <button type="button" @click="copy()"
            class="px-3 py-2 rounded-lg bg-gray-900 text-white text-sm font-semibold">
        <span x-text="copied ? '✓ Copiat!' : '🔗 Copiază linkul'"></span>
    </button>
    <template x-if="navigator.share">
        <button type="button" @click="nativeShare()"
                class="px-3 py-2 rounded-lg border border-gray-300 text-gray-700 text-sm font-semibold">
            📤 Distribuie
        </button>
    </template>
</div>
