# WaldRadler-Zähler (bollenhut-zahler)

Small personal web app: three clickable tiles (Bollenhut, Kuckucksuhr, Windrad) that count clicks,
play a sound and store every click – with geolocation if the user allows it – in `data/clicks.json`.
Runs only locally; no external services, no frameworks, no Composer dependencies.

## Run

```bash
php -S localhost:8000      # from this folder, then open http://localhost:8000
```

PHP 8.1+. Geolocation needs a secure context: `localhost` works, a LAN IP over plain http does not.

## Structure

```
index.php            single entry point (front controller), the only PHP file served
config.php           title, timezone, data file, areas (key => label)
style.css, app.js    frontend (vanilla JS)
<area>.png/.mp3      image + sound per area, named after the area key (supplied by the user)
src/
  bootstrap.php      autoloader (App\ => src/) + e() escape helper
  Core/              mini framework: App (wiring, routes, error handling), Router,
                     Request, Response, View, HttpException
  Controller/        request handling – reads input, calls repos, returns a Response
  Repo/              persistence (JSON file with flock) – the only place that touches data/
  Model/             plain data / display objects (Area, Click, GeoPoint), no I/O
views/               PHP templates, layout.php wraps every page; output only, no logic
data/clicks.json     created on first click; git-ignored (personal geo data)
```

## Routes (`index.php?r=<name>`)

| Method | r        | Purpose                                                   |
|--------|----------|-----------------------------------------------------------|
| GET    | (home)   | page with current totals (server-rendered)                |
| GET    | totals   | `{"totals": {"bollenhut": 3, ...}}`                       |
| POST   | click    | body `{"area": "...", "geo": {lat, lng, accuracy}\|null}` |
| GET    | clicks   | all clicks with coordinates as GeoJSON (for a map)        |

Routes are registered in `src/Core/App.php`. Errors leave as JSON `{"error": "..."}`, thrown via `HttpException`.

## Data format (`data/clicks.json`)

```json
{
  "updated": "2026-12-04T20:15:00+01:00",
  "areas": {
    "bollenhut": {
      "total": 1,
      "clicks": [
        { "area": "bollenhut", "timestamp": "2026-12-04T20:15:00+01:00",
          "geo": { "lat": 48.0, "lng": 8.0, "accuracy": 12.5 } }
      ]
    }
  }
}
```

One entry per click, grouped per area; `total` is rewritten on every click. `geo` is `null` when the
location was declined or unavailable – the click still counts. Never change this format without
migrating existing data: it is the user's long-term record.

## Conventions

- `declare(strict_types=1)` everywhere, `final` classes, readonly constructor properties, typed signatures.
- Naming: **Repo** = storage access, **Model** = data for display/transfer. Do not put I/O in models
  or logic in views.
- Views escape all output with `e()`.
- Wiring is manual in `App::router()` – no container, no magic.
- New area: add it to `config.php` and drop `<key>.png` and `<key>.mp3` in the root. Nothing else.
- Keep it simple: no frameworks, no build step, no external CDNs, no data leaving the machine.
- UI texts are German; code and comments English.
