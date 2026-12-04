# WaldRadler-Zähler (bollenhut-zahler)

Small personal web app: three clickable tiles (Bollenhut, Kuckucksuhr, Windrad) that count clicks,
play a random sound from its folder and store every click – with geolocation if the user allows it – in `data/clicks.csv`.
Runs only locally; no external services, no frameworks, no Composer dependencies.

## Run

```bash
docker compose up -d       # Apache + PHP 8.3, http://localhost:8030 (folder is bind-mounted live)
docker compose down        # stop
# without Docker: php -S localhost:8000  (ignores .htaccess)
```

PHP 8.1+. Port 8030 is bound to 127.0.0.1 only. Geolocation needs a secure context: `localhost`
works, a LAN IP over plain http does not. `.htaccess` files deny everything except `index.php` and
the assets (config, src/, views/, data/, CLAUDE.md, README.md, docker-compose.yml return 403).

## Structure

```
index.php            single entry point (front controller), the only PHP file served
config.php           title, timezone, data file, areas (key => label, image, sounds folder)
docker-compose.yml   php:8.3-apache, project folder mounted to /var/www/html, port 8030
app.js               frontend (vanilla JS)
assets/css/          style.css
assets/images/       one image per area (paths set in config.php)
assets/audio/<area>/ one folder per area with several audio files (mp3/ogg/wav/m4a);
                     on each click one of them is played at random (folders set in config.php)
src/
  bootstrap.php      autoloader (App\ => src/) + e() escape helper
  Core/              mini framework: App (wiring, routes, error handling), Router,
                     Request, Response, View, HttpException
  Controller/        request handling – reads input, calls repos, returns a Response
  Repo/              file access: ClickRepo (data/clicks.csv with flock, the only place
                     that touches data/), SoundRepo (lists the files of a sound folder)
  Model/             plain data / display objects (Area, Click, GeoPoint), no I/O
views/               PHP templates, layout.php wraps every page; output only, no logic
data/clicks.csv      created on first click; git-ignored (personal geo data)
```

## Routes (`index.php?r=<name>`)

| Method | r        | Purpose                                                   |
|--------|----------|-----------------------------------------------------------|
| GET    | (home)   | page with current totals (server-rendered)                |
| GET    | totals   | `{"totals": {"bollenhut": 3, ...}}`                       |
| POST   | click    | body `{"area": "...", "geo": {lat, lng, accuracy}\|null}` |
| GET    | clicks   | all clicks with coordinates as GeoJSON (for a map)        |

Routes are registered in `src/Core/App.php`. Errors leave as JSON `{"error": "..."}`, thrown via `HttpException`.

## Data format (`data/clicks.csv`)

Plain CSV, comma-separated, one header row, then one row per click, append-only:

```csv
timestamp,type,lat,lng,accuracy
2026-12-04T20:15:00+01:00,bollenhut,48.05,8.2,12
2026-12-04T20:16:10+01:00,windmill,,,
```

- `timestamp`: ISO 8601 with offset (Europe/Berlin).
- `type`: the area key from `config.php` – `bollenhut`, `coocoo` or `windmill`.
- `lat`, `lng`, `accuracy` (metres): empty when the location was declined or unavailable – the click
  still counts.
- Totals are not stored; they are the number of rows per `type` (`ClickRepo::totals()`).

Rows are only ever appended, never rewritten. Never change the columns or rename a type without
migrating existing rows: this file is the user's long-term record. (An older `data/clicks.json` from
the first version may still exist; it is no longer read.)

## Conventions

- `declare(strict_types=1)` everywhere, `final` classes, readonly constructor properties, typed signatures.
- Naming: **Repo** = storage access, **Model** = data for display/transfer. Do not put I/O in models
  or logic in views.
- Views escape all output with `e()`.
- Wiring is manual in `App::router()` – no container, no magic.
- Assets live under `assets/`: `css/`, `images/`, `audio/`. File names need not match the area key
  (e.g. `coo-coo-clock.png` for `coocoo`): every area lists its `label`, `image` (file) and `sounds`
  (folder), relative to the project root, in `config.php`. `SoundRepo` lists the folder's audio files
  per page load, `Area` carries them to the view as a JSON `data-sounds` attribute, and `app.js` picks
  one at random per click (never the same file twice in a row). Add or remove sounds by just
  dropping files into the folder – no code or config change.
- New area: add an entry (label, image, sounds) to `config.php` and drop the files into
  `assets/images/` and a new folder in `assets/audio/`. Nothing else.
  The area key is stored with every click – never rename an existing key.
- Keep it simple: no frameworks, no build step, no external CDNs, no data leaving the machine.
- UI texts are German; code and comments English.
