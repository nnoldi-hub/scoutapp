<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">🪪 Profil scout</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            @if (session('status'))
                <div class="bg-green-50 text-green-800 border border-green-200 rounded-lg p-3">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('scout.update') }}" class="bg-white rounded-2xl shadow p-6 space-y-5">
                @csrf
                @method('PATCH')

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nume de utilizator</label>
                    <div class="flex items-center">
                        <span class="px-3 py-2 bg-gray-100 border border-r-0 border-gray-300 rounded-l-lg text-gray-500 text-sm">/scout/</span>
                        <input type="text" name="username" value="{{ old('username', $suggestedUsername) }}" required
                               minlength="3" maxlength="30" pattern="[a-z0-9_\-]+"
                               class="flex-1 border-gray-300 rounded-r-lg">
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Litere mici, cifre, „-” și „_”. Apare în linkul profilului.</p>
                    <x-input-error :messages="$errors->get('username')" class="mt-1" />
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Despre mine</label>
                    <textarea name="bio" rows="3" maxlength="500"
                              placeholder="ex: Urmăresc tinerii din Bundesliga și La Liga. Specialitate: mijlocași ofensivi."
                              class="w-full border-gray-300 rounded-lg">{{ old('bio', $user->bio) }}</textarea>
                    <x-input-error :messages="$errors->get('bio')" class="mt-1" />
                </div>

                <label class="flex items-start gap-3 p-4 rounded-lg border border-gray-200 cursor-pointer">
                    <input type="checkbox" name="profile_public" value="1" @checked(old('profile_public', $user->profile_public))
                           class="mt-1 rounded border-gray-300 text-indigo-600">
                    <span>
                        <span class="font-medium text-gray-900">🌍 Profil public</span>
                        <span class="block text-sm text-gray-600">
                            Oricine are linkul vede numele, descrierea, statisticile, toate predicțiile și
                            <strong>doar analizele marcate ca publice</strong> (inclusiv înregistrarea vocii).
                        </span>
                    </span>
                </label>

                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3 text-sm text-yellow-900">
                    👨‍👦 Dacă scoutul are sub 16 ani, activarea profilului public și publicarea vocii lui ar trebui făcute cu acordul unui părinte.
                </div>

                <div class="flex justify-end">
                    <button class="px-5 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white font-semibold">Salvează</button>
                </div>
            </form>

            @if ($user->username)
                <div class="bg-white rounded-2xl shadow p-6 space-y-3">
                    <div class="font-semibold text-gray-800">Linkul profilului</div>
                    <a href="{{ route('scout.show', $user->username) }}" target="_blank" class="text-indigo-600 hover:underline break-all">
                        {{ route('scout.show', $user->username) }}
                    </a>
                    <p class="text-sm text-gray-500">
                        {{ $user->profile_public ? 'Profilul e public.' : 'Profilul e privat: doar tu îl poți previzualiza.' }}
                        Cât timp aplicația rulează doar pe calculatorul tău, linkul nu se deschide la alții. Va funcționa după ce o punem online.
                    </p>
                    @include('scout._share', [
                        'shareUrl' => route('scout.show', $user->username),
                        'shareText' => 'Uite analizele mele de fotbal pe ScoutPro:',
                    ])
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
