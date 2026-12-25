# Compito delle vacanze (Laravel): Capitan Babbo Navale

Ahoy, sviluppatori, e buone feste!

A dicembre la celebre agenzia di arrembaggi **Mari & Malaffari** cambia bandiera e salpa verso i mari gelati sotto il comando di **Capitan Babbo Navale** e della sua ciurma di elfi corsari, a bordo della nave-slitta *La Renna Nera*.

Durante le vacanze realizzerete da zero un mini-sito multipagina in **Laravel** mettendo in pratica ciò che abbiamo studiato nelle lezioni **L42, L43 e L44** (struttura del progetto, routing, viste, layout e direttive Blade): il portale ufficiale delle **spedizioni natalizie corsare**, con la ciurma, il catalogo delle missioni, i filtri per categoria e la scheda di dettaglio di ogni impresa.

> **Scadenza:** l'esercizio va completato entro il **12 gennaio**.
>
> **Nota:** Non serve ancora il database né i form con `POST` (li affronteremo al rientro). Nella cartella dell'esercizio trovate il file **`dati.php`** già pronto con gli array `$ciurma` e `$missioni`: potete copiarli direttamente in una variabile nella vista (con `@php ... @endphp`) oppure usarli nelle rotte in `routes/web.php`.

---

## 1. Layout condiviso e partials

Organizzate le viste in `resources/views/` usando l'ereditarietà di Blade vista a lezione (`@extends`, `@section`, `@yield`):

- create un layout principale in `resources/views/layouts/app.blade.php`;
- includete **Bootstrap 5** via CDN (CSS nell'`<head>` e JS prima della chiusura del `<body>`);
- predisponete nel layout:
  - `@yield('title', 'Capitan Babbo Navale')` nel tag `<title>`;
  - `@yield('head')` per eventuali stili specifici di una singola pagina;
  - `@yield('content')` per il contenuto principale;
  - `@yield('footer-scripts')` per eventuali script specifici;
- create almeno due **partials** in `resources/views/partials/`:
  - `navbar.blade.php` (menu Bootstrap responsive con link a tutte le pagine principali);
  - `footer.blade.php` (footer coerente con il tema piratesco-natalizio);
- includete navbar e footer nel layout usando `@include`.

---

## 2. Pagine statiche (`Route::view`)

Nel file `routes/web.php`, collegate almeno tre pagine statiche usando `Route::view(...)`, tutte basate sul layout `layouts.app`:

- `/` — **Home** (`home.blade.php`): presentazione di **Capitan Babbo Navale** e della nave-slitta *La Renna Nera*, una sezione hero Bootstrap e pulsanti rapidi verso le missioni e la ciurma;
- `/ciurma` — **Gli Elfi Corsari** (`ciurma.blade.php`): presentate i membri dell'equipaggio usando l'array `$ciurma` fornito in `dati.php` (copiato nella vista con `@php ... @endphp` o passato dalla rotta) e mostrandoli in card Bootstrap con `@foreach` o `@each`;
- `/porto` — **Il Porto del Polo Nord** (`porto.blade.php`): coordinate del molo ghiacciato, orari della marea della Vigilia e una breve sezione FAQ per aspiranti elfi corsari (non è richiesto l'invio di un form lato server).

---

## 3. Il Catalogo delle Missioni (`Route::get` + Blade)

Create la rotta `GET /missioni` che mostra la vista `resources/views/missioni/index.blade.php` usando l'array `$missioni` fornito in **`dati.php`** (potete definirlo in una variabile nella vista con `@php ... @endphp` oppure passarlo dalla rotta).

Ogni missione nell'array ha queste chiavi:

- `id` (numero intero univoco, es. `1`, `2`, `3`, ...);
- `titolo` (stringa, es. `"Arrembaggio al Galeone dei Panettoni"`, `"Sbarco segreto sull'Isola dei Giocattoli"`);
- `categoria` (es. `regali`, `dolci`, `galeoni`, `isole`);
- `descrizione` (stringa);
- `dobloni_cioccolato` (numero intero — il bottino stimato);
- `disponibile` (`true` o `false`);
- `tempesta_neve` (`true` o `false` — indica una missione ad alto rischio);
- `nota_capitano` *(opzionale: presente solo su alcune missioni, assente o `null` sulle altre)*.

Nella vista `missioni/index.blade.php`:

- create un partial `resources/views/partials/missione-card.blade.php` per disegnare la singola card Bootstrap di una missione;
- stampate tutti i dati usando la sintassi sicura `{{ ... }}`;
- mostrate l'elenco usando `@forelse ... @empty ... @endforelse` (oppure `@each` abbinato a un controllo `@empty`) così da mostrare un alert Bootstrap nel caso in cui l'elenco sia vuoto;
- utilizzate le **direttive condizionali Blade** (`@if` / `@else`, `@unless`, `@isset`, `@includeWhen`):
  - mostrate un badge verde **"Arruolamento aperto"** se `disponibile` è `true`, oppure rosso **"Ciurma al completo"** se è `false`;
  - mostrate un badge **"Allerta tempesta di neve"** solo se `tempesta_neve` è `true` (provate a farlo con `@includeWhen`);
  - mostrate un piccolo box con la nota di Capitan Babbo Navale solo quando `nota_capitano` è valorizzata (`@isset`);
  - aggiungete un pulsante **"Dettagli missione"** che punta alla scheda della singola missione (`/missioni/{id}`).

---

## 4. Scheda di dettaglio (`Route::get('/missioni/{id}', ...)`)

Create una rotta parametrica `GET /missioni/{id}` che:

- cerca la missione corrispondente all'`id` ricevuto nell'URL;
- se la trova, mostra la vista `resources/views/missioni/show.blade.php` con tutte le informazioni della missione (titolo, categoria, descrizione completa, bottino in dobloni di cioccolato, stato dell'arruolamento, eventuale allerta tempesta e nota del capitano) e un pulsante **"Torna alle missioni"**;
- se l'`id` non esiste, gestisce il caso in modo pulito (usando `abort(404)` oppure mostrando una vista dedicata con un messaggio chiaro e un link per tornare a `/missioni`).

---

## 5. Filtro per categoria (`Route::get('/missioni/categoria/{categoria}', ...)`)

Create una rotta parametrica `GET /missioni/categoria/{categoria}` che:

- filtra l'array delle missioni mantenendo solo quelle appartenenti alla categoria richiesta;
- riutilizza la stessa vista `missioni.index` passando le missioni filtrate e il nome della categoria attiva;
- mostra in cima alla pagina dei pulsanti/link Bootstrap per filtrare velocemente tra **Tutte** e le varie categorie (`regali`, `dolci`, `galeoni`, `isole`);
- se viene richiesta una categoria senza missioni, mostra un messaggio chiaro tramite il ramo `@empty` del `@forelse`.

---

## 6. Endpoint JSON (ripasso L43)

Come visto a lezione con `/pizze`, aggiungete in `routes/web.php` due rotte che restituiscono direttamente i dati in formato JSON:

- `GET /api-missioni`: restituisce l'intero array delle missioni;
- `GET /api-missioni/{id}`: restituisce la singola missione (o un errore `404` se non esiste).

---

## 7. Missioni bonus

Una volta completate tutte le parti obbligatorie, potete aggiungere una o più di queste funzionalità:

- **Evitare duplicazioni dei dati:** spostate l'array delle missioni in un file dedicato (es. `config/missioni.php` letto con `config('missioni')`) invece di ripeterlo in ogni rotta;
- **Voce attiva nella navbar:** evidenziate automaticamente il link della pagina corrente usando `request()->is(...)` dentro un `@if`;
- **Secondo layout:** create un secondo layout `resources/views/layouts/minimal.blade.php` (come visto in L44) e usatelo per una pagina speciale `/codice-elfo-corsaro` con le regole della nave-slitta;
- **Riepilogo del bottino:** mostrate in cima al catalogo il numero totale di missioni, quante hanno l'arruolamento aperto e il totale dei dobloni di cioccolato in palio;
- **Cura grafica:** personalizzate colori, icone (es. Bootstrap Icons), immagini e testi in perfetto stile piratesco-natalizio.

---

## 8. Prima della consegna (entro il 12 gennaio)

Controllate che:

- il progetto si avvii senza errori PHP o Blade;
- tutte le pagine siano raggiungibili dalla navbar (anche da mobile);
- il layout, la navbar e il footer siano condivisi e non duplicati in ogni vista;
- il catalogo gestisca correttamente sia il caso con missioni sia il caso vuoto;
- i link alle schede di dettaglio (`/missioni/{id}`) e alle categorie (`/missioni/categoria/{categoria}`) funzionino e gestiscano ID o categorie inesistenti senza crash;
- tutti i dati stampati usino `{{ ... }}` per l'escaping sicuro.

Buon vento, buone feste e buon codice, ciurma!
