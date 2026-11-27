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

### ✅ Aplicația online: https://scoutapp.ro (2026-11-27)
- [x] Domeniu `scoutapp.ro`, hosting Hostico (cPanel), domeniu addon pe contul `modulia.ro`
- [x] Cod pe GitHub: `nnoldi-hub/scoutapp`, clonat în `~/repositories/scoutapp`
- [x] Document Root pentru scoutapp.ro: `repositories/scoutapp/public`
- [x] Bază de date `rlwrgzez_scoutapp`, utilizator `rlwrgzez_david`, migrări rulate
- [ ] SSL (AutoSSL) activ: lacăt pe https://scoutapp.ro
- [ ] Cron pentru coadă (o dată pe minut)
- [ ] Extensii PHP + limită de upload 20M verificate
- [ ] Testat de pe telefon: înregistrare → transcriere → raport AI

### Pagina de prezentare (landing): pagina lui David
- [ ] `scoutapp.ro` arată pagina de prezentare în loc de pagina de start Laravel
- [ ] Prezentarea lui David: textul vine din „Profil scout → Despre mine”, cifrele se calculează automat
- [ ] „Cum citești rapoartele mele”: explicația secțiunilor + exemplu de raport
- [ ] Rapoarte publice (ultimele 6) + istoricul predicțiilor
- [ ] Formularul „Cere acces”, cu protecție anti-spam (câmp capcană + max. 5 cereri pe oră de la același IP)
- [ ] Căsuța „📬 Solicitări de acces” în aplicație: aprobă / respinge / notițe / răspuns pe email
- [ ] Pe server: `SCOUTING_FEATURED_SCOUT=<username-ul lui David>` în `.env` + profil public activat
- [ ] Dacă variabila lipsește, pagina arată varianta generală ScoutPro

## Publicare pe server (de fiecare dată)
Pe calculator: `git add .` → `git commit -m "..."` → `git push`
Pe server (Terminal cPanel):
```
cd ~/repositories/scoutapp
bash deploy.sh
```
Scriptul pune site-ul în mentenanță, ia codul nou, instalează pachetele, construiește stilurile, rulează migrările, optimizează și repune site-ul online.

Cron (cPanel → Cron Jobs, Once Per Minute):
```
cd /home/rlwrgzez/repositories/scoutapp && /opt/alt/php83/usr/bin/php artisan queue:work --stop-when-empty --max-time=50 >/dev/null 2>&1
```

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
- **2026-11-27:** Pe pagina lui David nu apar date de contact, vârstă, școală sau oraș. Cererile de acces ajung în aplicație, iar răspunsul se trimite pe email, de către familie / David.
- **2026-11-27:** Aprobarea unei cereri e deocamdată doar o evidență; rapoartele private se trimit manual. (Idee viitoare: link privat cu acces temporar.)
- **2026-11-27:** **Aplicația e folosită doar de David.** Înregistrarea de conturi noi e închisă (`/register` → 404) și butoanele „Devino scout” sunt ascunse. Venitul vine din rapoartele cerute prin formularul „Cere acces”. Se poate redeschide cu `SCOUTING_REGISTRATION_OPEN=true` în `.env`.
- **2026-11-27:** Costurile OpenAI: aprox. 3–4 cenți pentru o analiză de 5 minute (transcriere + raport). Limită lunară setată în contul OpenAI.

## Probleme întâlnite și soluții
| Data | Problemă | Soluție |
|---|---|---|
| 2026-11-27 | `routes/auth.php` lipsă la `migrate` | Arhiva fusese dezarhivată înainte de Breeze. Am instalat Breeze, apoi am dezarhivat din nou arhiva. |
| 2026-11-27 | `composer require openai-php/laravel` eșuat (conflict de versiuni) | `composer require openai-php/laravel -W` |
| 2026-11-27 | `cURL error 60: SSL certificate problem` la OpenAI | `cacert.pem` în `C:\n\laragon\etc\ssl\` + `curl.cainfo` și `openssl.cafile` adăugate în `php.ini` cu `Add-Content` |
| 2026-11-27 | Transcrierea rămânea la „Audio salvat” | Terminalul 3 (`queue:listen`) nu rula. Trebuie pornit de fiecare dată. |
| 2026-11-27 | `git: not a git repository` | Lipsea `git init` |
| 2026-11-27 | Server: `composer install` → `escapeshellarg()` nedefinită | Hostico o dezactivează; rulăm `php -d disable_functions= ~/bin/composer ...` (inclus în `deploy.sh`) |
| 2026-11-27 | Server: comenzile `artisan` nu afișau nimic | Lipsea folderul `vendor` (`composer install` nu rulase) |
| 2026-11-27 | Server: `No APP_KEY variable was found` | `APP_KEY=` lipsea din `.env` și s-a lipit de linia de deasupra; adăugat pe linie nouă, apoi `key:generate --force` |
| 2026-11-27 | ⚠️ Mutasem `public_html` (site-ul modulia.ro + celelalte) | Refăcut imediat. Pe acest cont rulează și alte site-uri, deci **nu se atinge `public_html`**! |
| 2026-11-27 | Server: eroare 500 de la Apache | Linia `Options -MultiViews -Indexes` din `public/.htaccess` nu e permisă la Hostico; scoasă |

## Jurnal pe zile
### 2026-11-27
- Etapa 0 + Etapa 1: proiect creat, Breeze instalat, înregistrare audio funcțională.
- Etapa 2: transcriere automată funcțională (testată, `DONE` în 6 secunde).
- Git inițializat, primul commit.
- Etapa 3: jucători + meniu (arhiva completă `scouting-complet.zip`).
- Etapa 4: AI Scout (de testat).
- Etapa 5: predicții urmărite (de testat).
- Etapa 6: profil public + distribuire (de testat).
- 🚀 Aplicația pusă online pe scoutapp.ro (Hostico).
- Pagina de prezentare + script `deploy.sh`.
- Pagina principală devine pagina lui David, cu formular „Cere acces” și căsuța de solicitări.
- Înregistrare închisă: aplicația e doar pentru David.

## Cum pornesc aplicația (3 terminale în VS Code)
1. `npm run dev`
2. `php artisan serve`
3. `php artisan queue:listen --timeout=300`
