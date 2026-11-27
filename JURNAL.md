# ScoutPro: jurnal de dezvoltare

Aici notăm ce am făcut, ce am decis și ce urmează. Se actualizează la finalul fiecărei sesiuni de lucru.

## Mediu de lucru
- Windows + Laragon, proiect în `C:\n\laragon\www\scouting`
- Laravel 13, Breeze (Blade + Tailwind + Alpine), MySQL (baza `scouting`)
- Editor: VS Code
- Pornire: `npm run dev` + `php artisan serve` → http://127.0.0.1:8000

## Progres pe etape

### Etapa 0: Fundația
- [ ] Proiect Laravel creat
- [ ] MySQL configurat în `.env`
- [ ] Breeze instalat (login / înregistrare / profil)
- [ ] Git inițializat + primul commit
- [ ] Cont creat și dashboard vizibil

### Etapa 1: Butonul REC
- [ ] Tabelul `analyses` (migrare)
- [ ] Model `Analysis` + relația `User->analyses()`
- [ ] Pagina de înregistrare (MediaRecorder)
- [ ] Upload și salvare audio în `storage/app/private/analyses`
- [ ] Lista analizelor + pagina unei analize cu player (1x / 1.5x / 2x)
- [ ] Testat: înregistrare de 3 minute, ascultată înapoi
- [ ] Commit „Etapa 1”

### Etapa 2: Transcriere automată
- [ ] Pachet `openai-php/laravel` instalat + cheie API în `.env`
- [ ] Configurare `config/scouting.php` (model, limbă, prompt cu nume de jucători)
- [ ] Job în coadă `TranscribeAnalysisJob` (rulează după upload)
- [ ] Coloane noi: `error_message`, `transcribed_at`
- [ ] Pagina analizei: status live, transcriere, corectare manuală, „Încearcă din nou”
- [ ] Testat: înregistrare → transcriere apărută singură în 1–2 minute
- [ ] Commit „Etapa 2”

### Etapa 3: Fișa jucătorului
- [ ] Tabelul `players` + legătura `analyses.player_id` → `players.id`
- [ ] Model `Player` (URL cu slug: `/jucatori/jamal-musiala`, vârstă, inițiale)
- [ ] Pagini: listă cu căutare, adăugare, editare, fișa jucătorului
- [ ] La înregistrare: căutare jucător + „Adaugă ca jucător nou” dintr-un clic
- [ ] Pe pagina analizei: schimbarea jucătorului
- [ ] Linkuri „Jucători” și „Analize” în meniul de sus
- [ ] Testat: am adăugat 3 jucători și am făcut câte o analiză pentru fiecare
- [ ] Commit „Etapa 3”

### 🚦 Punct de validare (2 săptămâni de folosire reală)
- [ ] Câte analize pe săptămână face băiatul fără să i se amintească?
- [ ] Le reascultă / le arată prietenilor?

### Etapa 4: AI Scout (puncte forte, slabe, comparații, rezumat)
- [ ] Job `AnalyzeTranscriptJob` pornit automat după transcriere
- [ ] Prompt și model în `config/scouting.php` (`gpt-4o-mini`, schimbabil din `.env` cu `SCOUTING_ANALYSIS_MODEL`)
- [ ] Raport: rezumat de 30 s / 2 min, potențial /10, puncte forte/slabe, comparații, rol ideal, cluburi, predicții, etichete
- [ ] Detectarea jucătorului din vorbire (legare automată sau buton „Leagă analiza de el”)
- [ ] Buton „Generează” / „Regenerează” (de ex. după corectarea transcrierii)
- [ ] Fișa jucătorului: potențial mediu, puncte forte frecvente, comparații frecvente
- [ ] Testat pe o analiză de 2-3 minute
- [ ] Commit „Etapa 4”

### Etapa 5: Predicții urmărite
- [ ] Tabelul `predictions` (text, termen, status: pending / confirmed / failed, notă, sursă ai/manual)
- [ ] Butonul „+ Urmărește” la predicțiile găsite de AI în raport
- [ ] Pagina „🔮 Predicții”: statistici, predicție nouă de mână, secțiunile „De verificat”, „În așteptare”, „Istoric”
- [ ] Marcare „S-a adeverit / Nu s-a adeverit” cu notă, plus redeschidere, editare, ștergere
- [ ] Dashboard: precizie (%) + alertă pentru predicțiile ajunse la termen
- [ ] Fișa jucătorului: predicțiile despre el
- [ ] Testat: o predicție salvată din AI + una scrisă de mână + una marcată ca rezolvată
- [ ] Commit „Etapa 5”

### Etapa 6: Profil public + distribuire
- [ ] Coloane noi în `users`: `username`, `bio`, `profile_public`
- [ ] Pagina „🪪 Profil scout”: nume de utilizator, descriere, comutator public/privat
- [ ] Profil public `/scout/{username}`: statistici, precizie, analize publice, predicții
- [ ] Pagină publică pentru fiecare analiză: audio, raport AI, transcriere
- [ ] Buton „🌍 Publică / 🔒 Fă-o privată” pe fiecare analiză (implicit privată)
- [ ] Distribuire: WhatsApp, copiere link, meniul de distribuire al telefonului
- [ ] Previzualizare pentru proprietar chiar dacă profilul e privat
- [ ] Testat: profil activat, o analiză publicată, pagina deschisă într-o fereastră incognito
- [ ] Commit „Etapa 6”

### Următorul pas important: aplicația online (hosting)
- [ ] Linkurile de profil funcționează doar după publicarea pe internet (domeniu + server)

### Etapa 7: Comunitate (like, comentarii, urmăritori, feed)
- [ ] (urmează)

## Decizii luate
- **2026-11-27:** Breeze în loc de noile starter kit-uri: e mai simplu (Blade pur) și funcționează pe Laravel 13.
- **2026-11-27:** Audio salvat pe discul privat (`local`), servit doar proprietarului printr-o rută protejată.
- **2026-11-27:** Înregistrarea e limitată la 10 minute, la 64 kbps (aprox. 5 MB), ca să nu depășim limita de 25 MB a transcrierii.

- **2026-11-27:** Transcrierea rulează în fundal (coada `database`), ca pagina să nu aștepte. În dezvoltare pornim `php artisan queue:listen`.
- **2026-11-27:** Model de transcriere `whisper-1`, configurabil din `.env` (`SCOUTING_TRANSCRIBE_MODEL`).
- **2026-11-27:** Jucătorii sunt comuni pentru toți utilizatorii (oricine poate adăuga și edita), dar fiecare își vede doar propriile analize până la Etapa 6 (publicare).
- **2026-11-27:** Fără poze de jucători (drepturi de autor), ci avatar cu inițiale.
- **2026-11-27:** Raportul AI se salvează în `analyses.ai_data` (JSON), iar rezumatul scurt și în `analyses.summary`. AI-ul are instrucțiuni să nu inventeze informații care nu apar în ce spune autorul.
- **2026-11-27:** Dacă analiza AI eșuează, transcrierea rămâne vizibilă și apare un buton de reîncercare.
- **2026-11-27:** Predicțiile AI nu se salvează automat: băiatul alege ce urmărește („+ Urmărește”). Termenul implicit e 31 decembrie din anul spus.
- **2026-11-27:** Precizia = confirmate ÷ (confirmate + ratate). Cele în așteptare nu intră în calcul.
- **2026-11-27:** Pagina principală are acum controller propriu (`DashboardController`) în loc de funcție în `routes/web.php`.
- **2026-11-27:** Totul e privat implicit: profilul trebuie activat, iar fiecare analiză publicată separat. Un profil privat răspunde cu 404 („nu există”) pentru alții.
- **2026-11-27:** Pe profilul public apar toate predicțiile (sunt „CV-ul” scoutului), dar doar analizele marcate publice.
- **2026-11-27:** Setările profilului se salvează cu `forceFill`, deci `User.php` nu trebuie modificat.

## Probleme întâlnite și soluții
| Data | Problemă | Soluție |
|---|---|---|
| 2026-11-27 | `routes/auth.php` lipsă la `migrate` | Arhiva fusese dezarhivată înainte de Breeze. Am instalat Breeze, apoi am dezarhivat din nou arhiva. |
| 2026-11-27 | `composer require openai-php/laravel` eșuat (conflict de versiuni) | `composer require openai-php/laravel -W` |
| 2026-11-27 | `cURL error 60: SSL certificate problem` la OpenAI | `cacert.pem` în `C:\n\laragon\etc\ssl\` + `curl.cainfo` și `openssl.cafile` adăugate în `php.ini` cu `Add-Content` |
| 2026-11-27 | Transcrierea rămânea la „Audio salvat” | Terminalul 3 (`queue:listen`) nu rula. Trebuie pornit de fiecare dată. |
| 2026-11-27 | `git: not a git repository` | Lipsea `git init` |

## Jurnal pe zile
### 2026-11-27
- Etapa 0 + Etapa 1: proiect creat, Breeze instalat, înregistrare audio funcțională.
- Etapa 2: transcriere automată funcțională (testată, `DONE` în 6 secunde).
- Git inițializat, primul commit.
- Etapa 3: jucători + meniu (arhiva completă `scouting-complet.zip`).
- Etapa 4: AI Scout (de testat).
- Etapa 5: predicții urmărite (de testat).
- Etapa 6: profil public + distribuire (de testat).

## Cum pornesc aplicația (3 terminale în VS Code)
1. `npm run dev`
2. `php artisan serve`
3. `php artisan queue:listen --timeout=300`
