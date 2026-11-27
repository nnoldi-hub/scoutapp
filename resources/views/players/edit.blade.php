<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">✏️ Editează: {{ $player->name }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('players.update', $player) }}" class="bg-white rounded-2xl shadow p-6 space-y-6">
                @csrf
                @method('PATCH')
                @include('players._form')

                <div class="flex justify-end gap-3">
                    <a href="{{ route('players.show', $player) }}" class="px-4 py-2 rounded-lg border border-gray-300 text-gray-700">Renunță</a>
                    <button class="px-4 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white font-semibold">Salvează</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
