{{-- Formular comun pentru adăugare / editare jucător --}}
@php($input = 'w-full border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500')

<div class="space-y-4">
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Nume *</label>
        <input type="text" name="name" value="{{ old('name', $player->name) }}" required maxlength="100"
               placeholder="ex: Jamal Musiala" class="{{ $input }}">
        <x-input-error :messages="$errors->get('name')" class="mt-1" />
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Poziție</label>
            <select name="position" class="{{ $input }}">
                <option value="">—</option>
                @foreach (\App\Models\Player::POSITIONS as $position)
                    <option value="{{ $position }}" @selected(old('position', $player->position) === $position)>{{ $position }}</option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('position')" class="mt-1" />
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Data nașterii</label>
            <input type="date" name="birth_date" value="{{ old('birth_date', $player->birth_date?->format('Y-m-d')) }}"
                   class="{{ $input }}">
            <x-input-error :messages="$errors->get('birth_date')" class="mt-1" />
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Club</label>
            <input type="text" name="club" value="{{ old('club', $player->club) }}" maxlength="100"
                   placeholder="ex: Bayern München" class="{{ $input }}">
            <x-input-error :messages="$errors->get('club')" class="mt-1" />
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Campionat</label>
            <input type="text" name="league" value="{{ old('league', $player->league) }}" maxlength="100"
                   placeholder="ex: Bundesliga" class="{{ $input }}">
            <x-input-error :messages="$errors->get('league')" class="mt-1" />
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Naționalitate</label>
            <input type="text" name="nationality" value="{{ old('nationality', $player->nationality) }}" maxlength="60"
                   placeholder="ex: Germania" class="{{ $input }}">
            <x-input-error :messages="$errors->get('nationality')" class="mt-1" />
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Picior</label>
                <select name="foot" class="{{ $input }}">
                    <option value="">—</option>
                    @foreach (\App\Models\Player::FEET as $foot)
                        <option value="{{ $foot }}" @selected(old('foot', $player->foot) === $foot)>{{ ucfirst($foot) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Înălțime (cm)</label>
                <input type="number" name="height_cm" value="{{ old('height_cm', $player->height_cm) }}"
                       min="140" max="220" class="{{ $input }}">
            </div>
        </div>
    </div>
</div>
