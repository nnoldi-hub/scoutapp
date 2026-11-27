<?php

namespace App\Http\Controllers;

use App\Models\Player;
use App\Models\Prediction;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PlayerController extends Controller
{
    /** Lista jucătorilor, cu căutare */
    public function index(Request $request)
    {
        $q = trim((string) $request->input('q'));

        $players = Player::query()
            ->when($q !== '', fn ($query) => $query->where('name', 'like', "%{$q}%")
                ->orWhere('club', 'like', "%{$q}%"))
            ->withCount(['analyses' => fn ($query) => $query->where('user_id', $request->user()->id)])
            ->orderBy('name')
            ->paginate(30)
            ->withQueryString();

        return view('players.index', compact('players', 'q'));
    }

    /** Căutare rapidă (JSON) folosită pe pagina de înregistrare */
    public function search(Request $request)
    {
        $q = trim((string) $request->input('q'));

        if (mb_strlen($q) < 2) {
            return response()->json([]);
        }

        return Player::where('name', 'like', "%{$q}%")
            ->orderBy('name')
            ->limit(8)
            ->get()
            ->map(fn (Player $p) => $this->toJson($p));
    }

    public function create()
    {
        return view('players.create', ['player' => new Player()]);
    }

    public function store(Request $request)
    {
        $data = $this->validatePlayer($request);
        $data['created_by'] = $request->user()->id;

        $player = Player::create($data);

        // Adăugare rapidă din pagina de înregistrare
        if ($request->wantsJson()) {
            return response()->json($this->toJson($player), 201);
        }

        return redirect()->route('players.show', $player)->with('status', 'Jucătorul a fost adăugat.');
    }

    public function show(Request $request, Player $player)
    {
        // Deocamdată fiecare își vede doar propriile analize (publicarea vine în Etapa 6)
        $analyses = $player->analyses()
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        $predictions = Prediction::forUser($request->user()->id)
            ->where('player_id', $player->id)
            ->latest()
            ->get();

        return view('players.show', compact('player', 'analyses', 'predictions'));
    }

    public function edit(Player $player)
    {
        return view('players.edit', compact('player'));
    }

    public function update(Request $request, Player $player)
    {
        $player->update($this->validatePlayer($request));

        return redirect()->route('players.show', $player)->with('status', 'Fișa jucătorului a fost actualizată.');
    }

    private function validatePlayer(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'birth_date' => ['nullable', 'date', 'before:today', 'after:1950-01-01'],
            'nationality' => ['nullable', 'string', 'max:60'],
            'position' => ['nullable', Rule::in(Player::POSITIONS)],
            'club' => ['nullable', 'string', 'max:100'],
            'league' => ['nullable', 'string', 'max:100'],
            'foot' => ['nullable', Rule::in(Player::FEET)],
            'height_cm' => ['nullable', 'integer', 'min:140', 'max:220'],
        ]);
    }

    private function toJson(Player $player): array
    {
        return [
            'id' => $player->id,
            'name' => $player->name,
            'subtitle' => $player->subtitle(),
            'url' => route('players.show', $player),
        ];
    }
}
