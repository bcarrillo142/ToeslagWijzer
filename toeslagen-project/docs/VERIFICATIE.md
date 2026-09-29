# Bewijs van werking

De Docker-omgeving is op 29 september 2026 gecontroleerd met Docker Desktop
voor Linux-containers en Docker Compose v2.40.3-desktop.1. De controles hieronder
zijn daadwerkelijk uitgevoerd tijdens het voorbereiden van deze oplevering.

## Huidige architectuur

De Compose-omgeving bestaat uit drie services:

| Service | Functie | Gecontroleerde status |
| --- | --- | --- |
| `app` | Laravel 12 op PHP 8.2 | `Up` en `healthy`, hostpoort 8000 |
| `db` | MySQL 8.4 | `Up` en `healthy`, alleen intern op 3306 |
| `vite` | Node 22 en Vite development server | `Up`, hostpoort 5173 |

De services gebruiken samen het expliciete Docker-netwerk
`toeslagen_network`. Laravel bereikt MySQL via de servicenaam `db`.

## Uitgevoerde controles

| Controle | Werkelijk resultaat |
| --- | --- |
| `docker compose config --quiet` | Geslaagd zonder configuratiefouten |
| `docker compose up --build -d --wait` | Multi-stage app-image gebouwd en alle services gestart |
| `docker compose ps -a` | App en database healthy; Vite running |
| `http://localhost:8000/` | HTTP 200 |
| `http://localhost:8000/up` | HTTP 200; app-healthcheck geslaagd |
| MySQL-healthcheck | Geslaagde SQL-query met de applicatiegebruiker |
| `http://localhost:5173/@vite/client` | HTTP 200 |
| `public/hot` | Verwees naar `http://localhost:5173` |
| `php artisan migrate:status` | Drie migraties met status `Ran` |
| Host/container-hash van `routes/web.php` | Identiek; broncode-bindmount bevestigd |
| `vendor/laravel/framework` in app | Aanwezig via `vendor_data` |
| `node_modules/vite` in app en Vite-service | Aanwezig via `node_modules_data` |
| `php artisan test --no-ansi` | 2 tests geslaagd, 2 assertions, duur 0,47 seconde |
| `git check-ignore -v .env` | `.env` wordt genegeerd door `.gitignore` |
| `git ls-files .env` | Geen uitvoer; `.env` wordt niet gevolgd |
| `git check-ignore .env.example` | Geen match; `.env.example` wordt niet genegeerd |

De uitgevoerde Laravel-tests waren:

```text
PASS  Tests\Unit\ExampleTest
PASS  Tests\Feature\ExampleTest
Tests: 2 passed (2 assertions)
```

## Healthchecks en automatisch starten

De database-healthcheck voert een echte SQL-query uit met de geconfigureerde
applicatiegebruiker. De app-service heeft `depends_on` met
`condition: service_healthy` en start daardoor pas nadat MySQL bruikbaar is.

Het app-entrypoint controleert de Composer-dependencies, voert
`php artisan migrate --force --no-interaction` uit en start daarna de
Laravel-developmentserver. De app-healthcheck vraagt vervolgens `/up` op binnen
de container. Bij de controles werden zowel `db` als `app` healthy.

Vite draait als aparte Node-service. De Vite-client gaf HTTP 200 en `public/hot`
wees naar poort 5173. Daarmee zijn de developmentserver en HMR-koppeling
gecontroleerd. Een frontendwijziging zelf is niet als handmatige browsertest
vastgelegd.

## Migraties

De volgende migraties werden als `Ran` weergegeven:

```text
0001_01_01_000000_create_users_table
0001_01_01_000001_create_cache_table
0001_01_01_000002_create_jobs_table
```

Een eerdere schone, geïsoleerde Compose-test bevestigde bovendien dat een lege
database deze drie migraties automatisch kreeg zonder een handmatige
migratieopdracht.

## Volumes en persistentie

| Volume | Doel | Uitgevoerde controle |
| --- | --- | --- |
| `mysql_data` | MySQL-tabellen en databasegegevens | Na een restart waren de drie migratierecords nog aanwezig |
| `app_storage` | Laravel-storage, logs en eventueel lokale gegenereerde APP_KEY | Een tijdelijk markerbestand bleef na de restart aanwezig |
| `vendor_data` | Composer-packages | Laravel Framework was vanuit de app-container aanwezig |
| `node_modules_data` | npm-packages | Vite was vanuit app en Vite-service aanwezig |

Voor de persistentietest werd uitsluitend in `app_storage` een tijdelijk
markerbestand geschreven. Daarna zijn de bestaande services met
`docker compose restart` herstart en is met `docker compose up -d --wait` op de
healthchecks gewacht. Het markerbestand en de migratiestatus waren daarna nog
aanwezig. Het tijdelijke markerbestand is na de controle verwijderd.

In een eerdere geïsoleerde testomgeving werden daarnaast een database-proefrecord,
een storagebestand en de hash van de gegenereerde lokale APP_KEY gecontroleerd.
Deze bleven behouden na `down` en een nieuwe `up`. De aparte testcontainers en
testvolumes zijn daarna opgeruimd; de gewone projectvolumes zijn niet gewist.

## Screenshots

De onderstaande screenshots moeten nog handmatig worden gemaakt en in
`toeslagen-project/docs/screenshots/` worden geplaatst:

1. [`docs/screenshots/01-docker-compose-ps.png`](screenshots/01-docker-compose-ps.png) — uitvoer van `docker compose ps` met app en db healthy en Vite running.
2. [`docs/screenshots/02-applicatie.png`](screenshots/02-applicatie.png) — de werkende applicatie op http://localhost:8000.
3. [`docs/screenshots/03-migrations.png`](screenshots/03-migrations.png) — uitvoer van `docker compose exec app php artisan migrate:status` met de migraties op `Ran`.

De links werken pas nadat de afbeeldingen door de student zijn toegevoegd.
Zorg dat op de screenshots geen `.env`, wachtwoorden of andere secrets zichtbaar
zijn.

## Grenzen van de verificatie

De huidige Laravel-welkomstpagina en technische Docker-omgeving zijn getest.
Concrete toeslagenfunctionaliteit en een loginproces zijn niet aanwezig en
konden daarom niet functioneel worden getest. De optionele DatabaseSeeder is
gedocumenteerd maar niet op de gewone projectdatabase uitgevoerd. Er is geen
Swarm-deployment, productiedeployment of belastingtest uitgevoerd.

De ZIP is een broncode-oplevering en bevat geen lokale database, Docker-images,
`.env`, `vendor` of `node_modules`. Uploaden naar Canvas en het maken van de
screenshots gebeuren handmatig.
