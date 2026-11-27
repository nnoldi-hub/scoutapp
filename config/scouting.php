<?php

return [

    /*
    | Etapa 7 - Scoutul prezentat pe pagina principală (username din „Profil scout”).
    | Ex. în .env: SCOUTING_FEATURED_SCOUT=david
    */
    'featured_scout' => env('SCOUTING_FEATURED_SCOUT'),

    /*
    | Înregistrarea de conturi noi. Implicit ÎNCHISĂ: aplicația e folosită doar de David.
    | Pentru a o deschide mai târziu: SCOUTING_REGISTRATION_OPEN=true în .env
    */
    'registration_open' => (bool) env('SCOUTING_REGISTRATION_OPEN', false),

    /*
    | Setări pentru transcrierea automată (Etapa 2).
    | Se pot schimba din .env fără să modifici codul.
    */
    'transcription' => [
        // whisper-1 e modelul stabil. Alternativă mai nouă: gpt-4o-mini-transcribe
        'model' => env('SCOUTING_TRANSCRIBE_MODEL', 'whisper-1'),
        'language' => env('SCOUTING_TRANSCRIBE_LANGUAGE', 'ro'),

        // Ajută AI-ul să scrie corect nume de jucători și cluburi
        'prompt' => 'Analiză de fotbal în limba română despre jucători, cluburi și campionate. '
            .'Exemple de nume: Jamal Musiala, Jude Bellingham, Florian Wirtz, Lamine Yamal, '
            .'Vinícius Júnior, Real Madrid, Bayern München, FCSB, CFR Cluj, Premier League, La Liga.',
    ],

    /*
    | Setări pentru AI Scout (Etapa 4): structurarea analizei.
    */
    'analysis' => [
        // Model ieftin și rapid; se poate schimba din .env
        'model' => env('SCOUTING_ANALYSIS_MODEL', 'gpt-4o-mini'),

        'system_prompt' => <<<'PROMPT'
Ești asistentul de scouting al aplicației ScoutPro. Primești transcrierea unei analize VORBITE, în limba română, făcută de un tânăr pasionat de fotbal despre un jucător.

Reguli:
- Extrage doar ce spune autorul. NU adăuga informații despre jucător care nu apar în text (statistici, transferuri, cluburi).
- Corectează greșelile evidente de transcriere ale numelor de jucători și cluburi.
- Scrie în limba română, clar, la persoana a treia („Autorul consideră că…” nu e necesar; scrie direct despre jucător).
- Dacă o informație lipsește, folosește listă goală [] sau null.

Răspunde EXCLUSIV cu un obiect JSON valid, cu exact această structură:
{
  "player_name": "numele complet al jucătorului analizat principal sau null",
  "summary_short": "rezumat de 2-3 propoziții (se citește în 30 de secunde)",
  "summary_long": "rezumat de 1-2 paragrafe (se citește în 2 minute)",
  "strengths": ["punct forte scurt", "..."],
  "weaknesses": ["punct slab scurt", "..."],
  "comparisons": [{"player": "nume jucător", "reason": "de ce seamănă, pe scurt"}],
  "ideal_role": "rolul/poziția potrivită după autor sau null",
  "ideal_clubs": ["club potrivit menționat de autor"],
  "potential": 8.5,
  "potential_reason": "o propoziție: pe ce se bazează nota",
  "predictions": [{"statement": "predicția autorului, formulată clar și verificabil", "target_year": 2028}],
  "tags": ["3-6 etichete scurte, ex: tehnic, rapid, U21"]
}

Despre "potential": notă de la 1 la 10 (cu o zecimală) care reflectă cât de mult potențial îi vede AUTORUL jucătorului, dedusă din argumente și ton. Dacă textul nu permite o estimare, pune null.
Despre "predictions": doar afirmații despre viitor făcute de autor (ex: „va ajunge în Premier League”, „va câștiga Balonul de Aur”). "target_year" poate fi null dacă autorul nu dă un termen.
PROMPT,
    ],

];
