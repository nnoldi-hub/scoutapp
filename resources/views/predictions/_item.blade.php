{{-- O predicție, cu acțiuni. Variabile: $prediction, $players --}}
<div class="p-4" x-data="{ editing: false, resolving: null }">
    <div class="flex items-start justify-between gap-3">
        <div class="flex-1 min-w-0">
            <p class="text-gray-900 font-medium">„{{ $prediction->statement }}”</p>
            <div class="text-sm text-gray-500 mt-1 flex flex-wrap gap-x-3 gap-y-1">
                @if ($prediction->player)
                    <a href="{{ route('players.show', $prediction->player) }}" class="text-indigo-600 hover:underline">⚽ {{ $prediction->player->name }}</a>
                @endif
                <span>📅 {{ $prediction->target_date ? 'până la '.$prediction->target_date->format('d.m.Y') : 'fără termen' }}</span>
                @if ($prediction->analysis)
                    <a href="{{ route('analyses.show', $prediction->analysis) }}" class="hover:underline">🎙 din analiză</a>
                @endif
                <span>făcută pe {{ $prediction->created_at->format('d.m.Y') }}</span>
            </div>
            @if ($prediction->resolution_note)
                <p class="text-sm text-gray-600 mt-1 italic">Notă: {{ $prediction->resolution_note }}</p>
            @endif
        </div>
        @php
            $badge = match (true) {
                $prediction->status === 'confirmed' => 'bg-green-100 text-green-800',
                $prediction->status === 'failed' => 'bg-red-100 text-red-800',
                $prediction->isDue() => 'bg-orange-100 text-orange-800',
                default => 'bg-gray-100 text-gray-700',
            };
        @endphp
        <span class="text-xs font-semibold px-2 py-1 rounded-full shrink-0 {{ $badge }}">
            {{ $prediction->statusLabel() }}
        </span>
    </div>

    {{-- Acțiuni --}}
    <div class="flex flex-wrap items-center gap-2 mt-3 text-sm">
        @if ($prediction->isPending())
            <button @click="resolving = resolving === 'confirmed' ? null : 'confirmed'"
                    class="px-3 py-1 rounded-lg bg-green-600 hover:bg-green-700 text-white font-semibold">✅ S-a adeverit</button>
            <button @click="resolving = resolving === 'failed' ? null : 'failed'"
                    class="px-3 py-1 rounded-lg bg-red-600 hover:bg-red-700 text-white font-semibold">❌ Nu s-a adeverit</button>
            <button @click="editing = !editing" class="px-3 py-1 text-indigo-600 hover:underline">✏️ Editează</button>
        @else
            <form method="POST" action="{{ route('predictions.reopen', $prediction) }}">
                @csrf
                <button class="px-3 py-1 text-indigo-600 hover:underline">↩️ Redeschide</button>
            </form>
        @endif

        <form method="POST" action="{{ route('predictions.destroy', $prediction) }}"
              onsubmit="return confirm('Ștergi predicția?')" class="ms-auto">
            @csrf
            @method('DELETE')
            <button class="text-red-600 hover:underline">Șterge</button>
        </form>
    </div>

    {{-- Confirmare rezolvare, cu notă opțională --}}
    <form x-show="resolving" style="display: none" method="POST" action="{{ route('predictions.resolve', $prediction) }}"
          class="mt-3 flex flex-col sm:flex-row gap-2">
        @csrf
        <input type="hidden" name="status" :value="resolving">
        <input type="text" name="resolution_note" maxlength="500"
               placeholder="Notă opțională (ex: a semnat cu Liverpool în iunie)"
               class="flex-1 border-gray-300 rounded-lg text-sm">
        <button class="px-4 py-2 rounded-lg bg-gray-900 text-white text-sm font-semibold">Confirmă</button>
    </form>

    {{-- Editare --}}
    <form x-show="editing" style="display: none" method="POST" action="{{ route('predictions.update', $prediction) }}"
          class="mt-3 space-y-2">
        @csrf
        @method('PATCH')
        <textarea name="statement" rows="2" maxlength="500" class="w-full border-gray-300 rounded-lg text-sm">{{ $prediction->statement }}</textarea>
        <div class="flex flex-col sm:flex-row gap-2">
            <select name="player_id" class="flex-1 border-gray-300 rounded-lg text-sm">
                <option value="">— fără jucător —</option>
                @foreach ($players as $p)
                    <option value="{{ $p->id }}" @selected((int) $prediction->player_id === (int) $p->id)>{{ $p->name }}</option>
                @endforeach
            </select>
            <input type="date" name="target_date" value="{{ $prediction->target_date?->format('Y-m-d') }}"
                   class="border-gray-300 rounded-lg text-sm">
            <button class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-semibold">Salvează</button>
        </div>
    </form>
</div>
