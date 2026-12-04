# WaldRadler-Zähler

A small personal web app with three clickable pictures – **Bollenhut**, **Kuckucksuhr** and **Windrad**.
Every click plays a random sound, counts up and is saved, with your location if you allow it.
Everything runs and stays on your own computer.

## TL;DR

Needs [Docker Desktop](https://www.docker.com/products/docker-desktop/) installed and running.

| Step               | Command / action                                       |
|--------------------|--------------------------------------------------------|
| Check Docker       | `docker --version`                                     |
| Go to the project  | `cd /d E:\dev-docker\src\waldradler\bollenhut-zahler` |
| Start              | `docker compose up -d`                                 |
| Open               | http://localhost:8030                                  |
| Stop               | `docker compose down`                                  |

## 1. Install Docker

The app runs in Docker, so you don't need to install PHP or a web server yourself.

1. Download **Docker Desktop** from https://www.docker.com/products/docker-desktop/
   (Windows, Mac and Linux are available).
2. Run the installer and keep the default settings.
   On Windows, allow the installer to set up **WSL 2** if it asks, and restart the computer if asked.
3. Start **Docker Desktop** and wait until it says *Engine running* (green bar at the bottom left).

Check that it works by opening a terminal (Windows: press `Win + R`, type `cmd`, press Enter) and running:

```cmd
docker --version
```

You should see something like `Docker version 29.x`.

## 2. Get the project

Download or copy the `bollenhut-zahler` folder to your computer, e.g. `E:\dev-docker\src\waldradler\bollenhut-zahler`.

## 3. Start the app

In the terminal, go to the project folder and start it:

```cmd
cd /d E:\dev-docker\src\waldradler\bollenhut-zahler
docker compose up
```

(On Mac/Linux just `cd` to the folder without `/d`.)

The first start downloads the web server image and takes a minute or two; later starts take seconds.
`-d` runs it in the background, so you can close the terminal afterwards.

> Older Docker versions use `docker-compose up -d` (with a hyphen) instead.

## 4. Open it in the browser

Open **http://localhost:8030**

- On the first click the browser asks whether the page may use your location.
  Click **Allow** to save coordinates with each click. If you decline, clicks are still counted, just without a location.
- Reloading the page always shows the current totals.

## 5. Stop the app

```cmd
cd /d E:\dev-docker\src\waldradler\bollenhut-zahler
docker compose down
```

Your counts are kept and are back the next time you run `docker compose up -d`.
The app also starts again on its own whenever Docker Desktop starts, until you stop it with `docker compose down`.

## Where things are

| What                    | Where                                                    |
|-------------------------|----------------------------------------------------------|
| Saved clicks            | `data/clicks.csv` (created on the first click)           |
| Pictures                | `assets/images/`                                         |
| Sounds                  | `assets/audio/<folder>/` – one folder per picture        |
| Title, pictures, sounds | `config.php`                                             |

- **More sounds:** drop more `.mp3` (or `.ogg`, `.wav`, `.m4a`) files into the matching folder in
  `assets/audio/` and reload the page. One of them is played at random per click.
- **Map data:** http://localhost:8030/index.php?r=clicks returns all clicks that have a location as
  GeoJSON, ready for a map (e.g. Leaflet or QGIS).
- **Data:** `data/clicks.csv` has one row per click with the columns `timestamp`, `type`
  (`bollenhut`, `coocoo`, `windmill`), `lat`, `lng` and `accuracy` (empty without location).
  It opens in Excel or LibreOffice; the totals on the page are simply the rows per type.
- **Backup:** copy `data/clicks.csv`. It holds every click and is not stored anywhere else.

## Troubleshooting

| Problem                                    | Fix                                                                      |
|--------------------------------------------|--------------------------------------------------------------------------|
| `docker: command not found` / not running  | Start Docker Desktop and wait for *Engine running*.                      |
| `port is already allocated` (8030)         | Another program uses the port. Change `8030` in `docker-compose.yml` to e.g. `8031` and open that port instead. |
| No location is asked / saved               | Use exactly `http://localhost:8030`; browsers only allow location on localhost or https. If you clicked *Block* once, allow it again via the icon left of the address bar. |
| No sound                                   | Check the folder in `assets/audio/` has audio files and the computer isn't muted. |
| Page shows old numbers or old pictures     | Reload with `Ctrl + F5`.                                                 |
