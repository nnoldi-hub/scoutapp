<?php

namespace App\Http\Controllers;

use App\Models\AccessRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AccessRequestController extends Controller
{
    /** Formularul public „Cere acces” de pe pagina principală */
    public function store(Request $request)
    {
        // Capcană pentru roboți: câmpul ascuns „website” trebuie să rămână gol
        if ($request->filled('website')) {
            return redirect()->to(url('/').'#acces')->with('access_sent', true);
        }

        $data = $request->validate([
            'scout' => ['required', 'string'],
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'organization' => ['nullable', 'string', 'max:150'],
            'role' => ['required', Rule::in(array_keys(AccessRequest::ROLES))],
            'player_interest' => ['nullable', 'string', 'max:200'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
            'consent' => ['accepted'],
        ], [
            'consent.accepted' => 'Te rugăm să confirmi că putem folosi datele pentru a-ți răspunde.',
            'message.min' => 'Spune-ne în câteva cuvinte ce te interesează.',
        ]);

        $scout = User::where('username', $data['scout'])->where('profile_public', true)->firstOrFail();

        AccessRequest::create([
            'scout_id' => $scout->id,
            'name' => $data['name'],
            'email' => $data['email'],
            'organization' => $data['organization'] ?? null,
            'role' => $data['role'],
            'player_interest' => $data['player_interest'] ?? null,
            'message' => $data['message'],
            'status' => AccessRequest::STATUS_NEW,
            'ip' => $request->ip(),
        ]);

        return redirect()->to(url('/').'#acces')->with('access_sent', true);
    }

    /** Căsuța cu solicitări (pentru scout, în aplicație) */
    public function index(Request $request)
    {
        $requests = AccessRequest::where('scout_id', $request->user()->id)
            ->orderByRaw("status = 'new' DESC")
            ->latest()
            ->paginate(20);

        return view('access-requests.index', compact('requests'));
    }

    /** Aprobă / respinge / notițe */
    public function update(Request $request, AccessRequest $accessRequest)
    {
        abort_unless((int) $accessRequest->scout_id === (int) $request->user()->id, 403);

        $data = $request->validate([
            'status' => ['required', Rule::in([AccessRequest::STATUS_NEW, AccessRequest::STATUS_APPROVED, AccessRequest::STATUS_REJECTED])],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $accessRequest->update($data + [
            'handled_at' => $data['status'] === AccessRequest::STATUS_NEW ? null : now(),
        ]);

        return back()->with('status', 'Solicitarea a fost actualizată.');
    }
}
