<?php

namespace App\Http\Controllers;

use App\Models\Analysis;
use App\Models\Player;
use App\Models\Prediction;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PredictionController extends Controller
{
    /** Pagina „Predicțiile mele” */
    public function index(Request $request)
    {
        $userId = $request->user()->id;
        $base = fn () => Prediction::forUser($userId)->with(['player', 'analysis']);

        return view('predictions.index', [
            'stats' => Prediction::statsFor($userId),
            'due' => $base()->due()->orderBy('target_date')->get(),
            'waiting' => $base()->pending()
                ->where(fn ($q) => $q->whereNull('target_date')->orWhereDate('target_date', '>', today()))
                ->orderByRaw('target_date IS NULL, target_date')
                ->get(),
            'resolved' => $base()->resolved()->latest('resolved_at')->limit(50)->get(),
            'players' => Player::orderBy('name')->get(['id', 'name']),
        ]);
    }

    /** Predicție nouă: scrisă de mână sau salvată din raportul AI al unei analize */
    public function store(Request $request)
    {
        $data = $request->validate([
            'statement' => ['required', 'string', 'max:500'],
            'target_date' => ['nullable', 'date', 'after:2000-01-01'],
            'player_id' => ['nullable', 'integer', 'exists:players,id'],
            'analysis_id' => ['nullable', 'integer', 'exists:analyses,id'],
            'source' => ['nullable', Rule::in(['ai', 'manual'])],
        ]);

        // Analiza trebuie să fie a utilizatorului
        if (! empty($data['analysis_id'])) {
            $analysis = Analysis::findOrFail($data['analysis_id']);
            abort_unless((int) $analysis->user_id === (int) $request->user()->id, 403);
            $data['player_id'] ??= $analysis->player_id;
        }

        $data['user_id'] = $request->user()->id;
        $data['source'] ??= 'manual';
        $data['status'] = Prediction::STATUS_PENDING;

        Prediction::create($data);

        return back()->with('status', '🔮 Predicția a fost salvată și va fi urmărită.');
    }

    /** Corectează textul sau termenul */
    public function update(Request $request, Prediction $prediction)
    {
        $this->ensureOwner($request, $prediction);

        $prediction->update($request->validate([
            'statement' => ['required', 'string', 'max:500'],
            'target_date' => ['nullable', 'date', 'after:2000-01-01'],
            'player_id' => ['nullable', 'integer', 'exists:players,id'],
        ]));

        return back()->with('status', 'Predicția a fost actualizată.');
    }

    /** S-a adeverit sau nu */
    public function resolve(Request $request, Prediction $prediction)
    {
        $this->ensureOwner($request, $prediction);

        $data = $request->validate([
            'status' => ['required', Rule::in([Prediction::STATUS_CONFIRMED, Prediction::STATUS_FAILED])],
            'resolution_note' => ['nullable', 'string', 'max:500'],
        ]);

        $prediction->update($data + ['resolved_at' => now()]);

        return back()->with('status', $data['status'] === Prediction::STATUS_CONFIRMED
            ? '✅ Bravo! Predicție confirmată.'
            : '❌ Predicție marcată ca ratată. Se întâmplă și celor mai buni scouteri.');
    }

    /** Redeschide o predicție rezolvată din greșeală */
    public function reopen(Request $request, Prediction $prediction)
    {
        $this->ensureOwner($request, $prediction);

        $prediction->update([
            'status' => Prediction::STATUS_PENDING,
            'resolved_at' => null,
            'resolution_note' => null,
        ]);

        return back()->with('status', 'Predicția a fost redeschisă.');
    }

    public function destroy(Request $request, Prediction $prediction)
    {
        $this->ensureOwner($request, $prediction);
        $prediction->delete();

        return back()->with('status', 'Predicția a fost ștearsă.');
    }

    private function ensureOwner(Request $request, Prediction $prediction): void
    {
        abort_unless((int) $prediction->user_id === (int) $request->user()->id, 403);
    }
}
