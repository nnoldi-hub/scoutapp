<?php

return [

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

];
