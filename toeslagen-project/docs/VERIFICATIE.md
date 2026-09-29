# Bewijs van werking

Uitgevoerd op 29 september 2026 met Docker Desktop (Linux-containers) en
Docker Compose v2.40.3-desktop.1.

## Resultaten

| Controle | Resultaat |
| --- | --- |
| `docker compose config --quiet` | Geslaagd |
| `docker compose up --build -d --wait` | Image gebouwd; app en db healthy |
| `http://localhost:8000/` | HTTP 200 |
| `http://localhost:8000/up` | HTTP 200 |
| `php artisan migrate:status` in app | Alle drie migraties Ran |
| Gebruiker in app (`id -u`) | 33: www-data |
| `.env` in container | Niet aanwezig |
| `public/build/manifest.json` | Aanwezig; Vite-build geslaagd |
| `public/storage` | Symbolische link aanwezig |
| `git check-ignore -v .env` | Genegeerd door .gitignore |
| `git check-ignore .env.example` | Geen match; niet genegeerd |
| `git ls-files .env` | Geen uitvoer; niet gevolgd |

## Eerste start en persistentie

Een afzonderlijk Compose-project `toeslagen-smoke` is gestart op hostpoort
18000, met eigen nieuwe database- en storagevolumes. Het gebruikte de gebouwde
app-image en `.env.example`, dus een lege APP_KEY en geen bestaande tabellen.
Een tijdelijke, niet meegeleverde Compose-override verving het env-bestand en
de hostpoort. De gewone projectdatabase is hierbij niet gewist of gereset.

De eerste start maakte automatisch de drie migraties en de applicatiesleutel
aan. Beide services werden healthy en `/` gaf HTTP 200 zonder handmatige
migratiestap.

Vervolgens is uitsluitend in die testomgeving een proefrecord in de cache-tabel
en een bestand in storage geschreven. Het bestand bevatte een hash van de
gegenereerde sleutel, niet de sleutel zelf. Na `down` en `up -d --wait` waren
het record, het bestand en dezelfde sleutel behouden. De controle meldde:

```text
PASS: database, storage and generated APP_KEY persisted across down/up.
Recreated / HTTP 200
```

De tijdelijke testomgeving is daarna met haar eigen volumes opgeruimd.
De gewone omgeving blijft beschikbaar op http://localhost:8000.

## Grenzen van deze verificatie

De bestaande Laravel-welkomstpagina is getest; er is nog geen toeslagenproces
of loginpagina om functioneel te testen. De optionele seeder is gedocumenteerd
maar niet op de bestaande database uitgevoerd. Er is geen Swarm-deployment of
productiebelastingtest uitgevoerd. De multi-stage frontend-build en beide
healthchecks zijn de gekozen extra onderdelen uit de opdracht.

De ZIP is een broncode-oplevering, geen export van de lokale database of images.
Uploaden naar Canvas gebeurt handmatig. Er is niets gecommit of gepusht.
