<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">📬 Solicitări de acces</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">

            @if (session('status'))
                <div class="bg-green-50 text-green-800 border border-green-200 rounded-lg p-3">{{ session('status') }}</div>
            @endif

            <p class="text-sm text-gray-500">
                Cereri trimise din formularul „Cere acces” de pe pagina principală. Răspunsul îl trimiți pe email.
                Butonul „✉️ Răspunde” deschide un email gata completat.
            </p>

            @forelse ($requests as $req)
                @php
                    $mailSubject = 'Răspuns la cererea de acces · ScoutPro';
                    $mailBody = "Bună ziua, {$req->name},\n\nVă mulțumim pentru interesul arătat.\n\n";
                    $mailto = 'mailto:'.$req->email.'?subject='.rawurlencode($mailSubject).'&body='.rawurlencode($mailBody);
                @endphp
                <div class="bg-white rounded-2xl shadow p-5 {{ $req->status === 'new' ? 'ring-2 ring-indigo-200' : '' }}" x-data="{ open: false }">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <div class="font-semibold text-gray-900">
                                {{ $req->name }}
                                @if ($req->organization)
                                    <span class="font-normal text-gray-500">· {{ $req->organization }}</span>
                                @endif
                            </div>
                            <div class="text-sm text-gray-500">
                                {{ $req->roleLabel() }} · {{ $req->email }} · {{ $req->created_at->format('d.m.Y H:i') }}
                            </div>
                        </div>
                        <span class="text-xs font-semibold px-2 py-1 rounded-full shrink-0
                            {{ $req->status === 'approved' ? 'bg-green-100 text-green-800' : ($req->status === 'rejected' ? 'bg-red-100 text-red-800' : 'bg-indigo-100 text-indigo-800') }}">
                            {{ $req->statusLabel() }}
                        </span>
                    </div>

                    @if ($req->player_interest)
                        <p class="mt-3 text-sm"><strong>Interes:</strong> {{ $req->player_interest }}</p>
                    @endif
                    <p class="mt-2 text-gray-800 whitespace-pre-line">{{ $req->message }}</p>

                    @if ($req->notes)
                        <p class="mt-3 text-sm text-gray-600 bg-gray-50 rounded p-2 whitespace-pre-line"><strong>Notițe:</strong> {{ $req->notes }}</p>
                    @endif

                    <div class="mt-4 flex flex-wrap items-center gap-2 text-sm">
                        <a href="{{ $mailto }}" class="px-3 py-1.5 rounded-lg bg-gray-900 text-white font-semibold">✉️ Răspunde</a>

                        @foreach (['approved' => '✅ Aprobă', 'rejected' => '❌ Respinge', 'new' => '↩️ Marchează ca nouă'] as $status => $label)
                            @if ($req->status !== $status)
                                <form method="POST" action="{{ route('access-requests.update', $req) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="{{ $status }}">
                                    <input type="hidden" name="notes" value="{{ $req->notes }}">
                                    <button class="px-3 py-1.5 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50">{{ $label }}</button>
                                </form>
                            @endif
                        @endforeach

                        <button @click="open = !open" class="ms-auto text-indigo-600 hover:underline">📝 Notițe</button>
                    </div>

                    <form x-show="open" style="display: none" method="POST" action="{{ route('access-requests.update', $req) }}" class="mt-3 flex gap-2">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="{{ $req->status }}">
                        <input type="text" name="notes" value="{{ $req->notes }}" maxlength="1000"
                               placeholder="ex: i-am trimis raportul despre X pe 28.11" class="flex-1 border-gray-300 rounded-lg text-sm">
                        <button class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-semibold">Salvează</button>
                    </form>
                </div>
            @empty
                <div class="bg-white rounded-2xl shadow p-8 text-center text-gray-500">
                    Încă nicio solicitare. Când cineva completează formularul de pe pagina principală, apare aici.
                </div>
            @endforelse

            {{ $requests->links() }}
        </div>
    </div>
</x-app-layout>
