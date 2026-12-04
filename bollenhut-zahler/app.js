/**
 * WaldRadler-Zähler – frontend.
 * Click on a tile: play one of its sounds (random), count up immediately, then ask for the
 * location (browser dialog) and store the click on the server – with
 * coordinates if allowed, without if not.
 */
(() => {
    'use strict';

    const ENDPOINT = 'index.php';
    const GEO_OPTIONS = { enableHighAccuracy: true, timeout: 10000, maximumAge: 30000 };

    const statusEl = document.querySelector('[data-status]');
    const tiles = new Map(); // area key => { button, totalEl, sounds, audio }

    document.querySelectorAll('[data-area]').forEach((button) => {
        tiles.set(button.dataset.area, {
            button,
            totalEl: button.querySelector('[data-total]'),
            sounds: JSON.parse(button.dataset.sounds || '[]'),
            audio: null, // currently / last played sound of this tile
        });
        button.addEventListener('click', () => onClick(button.dataset.area));
    });

    // Page restored from the browser's back/forward cache: refresh the numbers.
    window.addEventListener('pageshow', (event) => {
        if (event.persisted) {
            loadTotals();
        }
    });

    async function onClick(area) {
        const tile = tiles.get(area);
        playRandomSound(tile);
        showTotal(area, Number(tile.totalEl.textContent) + 1); // optimistic

        const geo = await getPosition();
        try {
            const data = await request('click', { area, geo });
            showTotals(data.totals);
            setStatus(geo ? 'Gespeichert mit Standort.' : 'Gespeichert ohne Standort.');
        } catch (error) {
            setStatus('Speichern fehlgeschlagen: ' + error.message, true);
            loadTotals();
        }
    }

    /** Stops the tile's running sound and plays a random one – not the same file twice in a row. */
    function playRandomSound(tile) {
        const choices = tile.sounds.length > 1
            ? tile.sounds.filter((src) => src !== tile.audio?.dataset.src)
            : tile.sounds;
        if (choices.length === 0) {
            return;
        }

        tile.audio?.pause();
        const src = choices[Math.floor(Math.random() * choices.length)];
        tile.audio = new Audio(src);
        tile.audio.dataset.src = src;
        tile.audio.play().catch(() => { /* broken file or autoplay blocked – counting still works */ });
    }

    /** Resolves with {lat, lng, accuracy} or null (declined, unavailable, timeout). */
    function getPosition() {
        return new Promise((resolve) => {
            if (!('geolocation' in navigator)) {
                resolve(null);
                return;
            }
            navigator.geolocation.getCurrentPosition(
                ({ coords }) => resolve({ lat: coords.latitude, lng: coords.longitude, accuracy: coords.accuracy }),
                () => resolve(null),
                GEO_OPTIONS,
            );
        });
    }

    async function loadTotals() {
        try {
            showTotals((await request('totals')).totals);
        } catch (error) {
            setStatus('Zählerstände konnten nicht geladen werden: ' + error.message, true);
        }
    }

    /** GET without body, POST (JSON) with body. */
    async function request(route, body) {
        const options = body === undefined
            ? {}
            : { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(body) };

        const response = await fetch(`${ENDPOINT}?r=${encodeURIComponent(route)}`, options);
        const data = await response.json().catch(() => null);
        if (!response.ok || data === null || data.error) {
            throw new Error(data?.error || `ungültige Serverantwort (HTTP ${response.status})`);
        }
        return data;
    }

    function showTotals(totals) {
        Object.entries(totals).forEach(([area, total]) => showTotal(area, total));
    }

    function showTotal(area, total) {
        const tile = tiles.get(area);
        if (!tile || tile.totalEl.textContent === String(total)) {
            return;
        }
        tile.totalEl.textContent = total;
        tile.totalEl.classList.remove('is-bumped');
        void tile.totalEl.offsetWidth; // restart the animation
        tile.totalEl.classList.add('is-bumped');
    }

    function setStatus(text, isError = false) {
        statusEl.textContent = text;
        statusEl.classList.toggle('is-error', isError);
    }
})();
