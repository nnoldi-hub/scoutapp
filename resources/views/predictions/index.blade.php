<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">🔮 Predicțiile mele</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            @if (session('status'))
                <div class="bg-green-50 text-green-800 border border-green-200 rounded-lg p-3">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="bg-red-50 text-red-800 border border-red-200 rounded-lg p-3">{{ $errors->first() }}</div>
            @endif

            {{-- Statistici: CV-ul de scout --}}
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                <div class="bg-white rounded-2xl shadow p-4 text-center">
                    <div class="text-sm text-gray-500">Total</div>
                    <div class="text-2xl font-bold text-gray-900">{{ $stats['total'] }}</div>
                </div>
                <div class="bg-white rounded-2xl shadow p-4 text-center">
                    <div class="text-sm text-gray-500">Confirmate</div>
                    <div class="text-2xl font-bold text-green-600">{{ $stats['confirmed'] }}</div>
                </div>
                <div class="bg-white rounded-2xl shadow p-4 text-center">
                    <div class="text-sm text-gray-500">Ratate</div>
                    <div class="text-2xl font-bold text-red-600">{{ $stats['failed'] }}</div>
                </div>
                <div class="bg-gray-900 rounded-2xl shadow p-4 text-center">
                    <div class="text-sm text-gray-300">Precizie</div>
                    <div class="text-2xl font-bold text-white">{{ $stats['accuracy'] !== null ? $stats['accuracy'].'%' : '—' }}</div>
                </div>
            </div>
            <p class="text-xs text-gray-500 -mt-3">Precizia = confirmate ÷ (confirmate + ratate). Predicțiile în așteptare nu contează.</p>

            {{-- Predicție nouă --}}
            <div class="bg-white rounded-2xl shadow p-6" x-data="{ open: false }">
                <button @click="open = !open" class="font-semibold text-indigo-700">
                    <span x-text="open ? '− Renunță' : '+ Predicție nouă scrisă de mână'"></span>
                </button>
                <form x-show="open" style="display: none" method="POST" action="{{ route('predictions.store') }}" class="mt-4 space-y-3">
                    @csrf
                    <input type="hidden" name="source" value="manual">
                    <textarea name="statement" rows="2" maxlength="500" required
                              placeholder="ex: Lamine Yamal va câștiga Balonul de Aur până în 2029"
                              class="w-full border-gray-300 rounded-lg"></textarea>
                    <div class="flex flex-col sm:flex-row gap-2">
                        <select name="player_id" class="flex-1 border-gray-300 rounded-lg">
                            <option value="">— jucător (opțional) —</option>
                            @foreach ($players as $p)
                                <option value="{{ $p->id }}">{{ $p->name }}</option>
                            @endforeach
                        </select>
                        <input type="date" name="target_date" class="border-gray-300 rounded-lg" title="Termen">
                        <button class="px-4 py-2 rounded-lg bg-indigo-600 text-white font-semibold">Salvează</button>
                    </div>
                </form>
            </div>

            {{-- De verificat --}}
            @if ($due->isNotEmpty())
                <div>
                    <h3 class="font-semibold text-orange-700 mb-2">⏰ Au ajuns la termen: s-au adeverit? ({{ $due->count() }})</h3>
                    <div class="bg-white rounded-2xl shadow divide-y border-2 border-orange-200">
                        @foreach ($due as $prediction)
                            @include('predictions._item')
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- În așteptare --}}
            <div>
                <h3 class="font-semibold text-gray-800 mb-2">⏳ În așteptare ({{ $waiting->count() }})</h3>
                <div class="bg-white rounded-2xl shadow divide-y">
                    @forelse ($waiting as $prediction)
                        @include('predictions._item')
                    @empty
                        <p class="p-4 text-gray-500">Nicio predicție în așteptare. Fă o analiză și spune ce crezi că se va întâmpla!</p>
                    @endforelse
                </div>
            </div>

            {{-- Rezolvate --}}
            @if ($resolved->isNotEmpty())
                <div>
                    <h3 class="font-semibold text-gray-800 mb-2">📜 Istoric</h3>
                    <div class="bg-white rounded-2xl shadow divide-y">
                        @foreach ($resolved as $prediction)
                            @include('predictions._item')
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
