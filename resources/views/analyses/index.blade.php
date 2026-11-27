<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Analizele mele</h2>
            <a href="{{ route('analyses.create') }}"
               class="bg-red-600 hover:bg-red-700 text-white text-sm font-semibold px-4 py-2 rounded-lg">
                🎙 Înregistrează
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

            @if (session('status'))
                <div class="mb-4 bg-green-50 text-green-800 border border-green-200 rounded-lg p-3">
                    {{ session('status') }}
                </div>
            @endif

            <div class="bg-white rounded-2xl shadow divide-y">
                @forelse ($analyses as $analysis)
                    <a href="{{ route('analyses.show', $analysis) }}"
                       class="flex items-center justify-between p-4 hover:bg-gray-50">
                        <div>
                            <div class="font-medium text-gray-900">{{ $analysis->title }}</div>
                            <div class="text-sm text-gray-500">
                                @if ($analysis->player)
                                    ⚽ {{ $analysis->player->name }} ·
                                @endif
                                {{ $analysis->created_at->format('d.m.Y H:i') }} · {{ $analysis->durationLabel() }}
                            </div>
                        </div>
                        <span class="text-xs font-semibold px-2 py-1 rounded-full bg-gray-100 text-gray-700 shrink-0">
                            {{ $analysis->is_public ? '🌍' : '🔒' }} {{ $analysis->statusLabel() }}
                        </span>
                    </a>
                @empty
                    <p class="p-6 text-gray-500">Nicio analiză încă.</p>
                @endforelse
            </div>

            <div class="mt-4">
                {{ $analyses->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
