# Docker-handleiding

## Vereisten en quickstart

Gebruik Docker Desktop met Linux-containers (Windows/macOS), of Docker Engine
met de Compose v2-plugin (Linux). Deze oplevering wordt getest met Compose
v2.40.3. PHP, Composer, Node en MySQL hoeven niet lokaal geinstalleerd te zijn.
Een internetverbinding is nodig voor de eerste image- en dependency-downloads.

Ga vanuit de repository naar de Laravel-root:

```sh
cd toeslagen-project
```

Alleen als `.env` nog niet bestaat: kopieer `.env.example` naar `.env`.
Overschrijf geen bestaande `.env` of APP_KEY.

PowerShell:

```powershell
if (!(Test-Path .env)) { Copy-Item .env.example .env }
```

Linux/macOS:

```sh
test -f .env || cp .env.example .env
```

Stel in `.env` eigen lokale waarden in voor `DB_PASSWORD` en
`DB_ROOT_PASSWORD`. Behoud `DB_CONNECTION=mysql`, `DB_HOST=db`, `DB_PORT=3306`,
`DB_DATABASE=toeslagen` en `DB_USERNAME=toeslagen_user`.
`APP_URL=http://localhost:8000`, `APP_ENV=local` en `APP_DEBUG=true` horen bij deze
lokale ontwikkelomgeving. `SESSION_DRIVER`, `CACHE_STORE` en `QUEUE_CONNECTION`
staan op `database`. APP_KEY mag bij de eerste start leeg zijn: het entrypoint
genereert dan een sleutel in het storage-volume. Een bestaande sleutel wordt
altijd gebruikt; het entrypoint wijzigt je lokale `.env` niet.

```sh
docker compose up --build
```

Open http://localhost:8000. Migraties worden automatisch uitgevoerd.
Gebruik eventueel `docker compose up --build -d` om op de achtergrond te starten.

## Architectuur

```mermaid
flowchart LR
    Browser -->|localhost:8000| App[Laravel / PHP 8.2]
    Browser -->|localhost:5173 HMR| Vite[Vite / Node 22]
    App -->|db:3306| DB[MySQL 8.4]
    DB --> DBVolume[(mysql_data)]
    App --> Storage[(app_storage)]
    App --> Vendor[(vendor_data)]
    Vite --> Modules[(node_modules_data)]
```

De app luistert in de container op 8000. De hostpoort is alleen op 127.0.0.1
gepubliceerd. Vite gebruikt hostpoort 5173. MySQL heeft geen gepubliceerde hostpoort. Alle services gebruiken
het expliciete netwerk `toeslagen_network`.

## Workflow en verificatie

Voer deze commando's uit vanuit de Laravel-root:

```sh
docker compose config --quiet
docker compose ps
docker compose logs -f
docker compose exec app php artisan migrate:status
docker compose exec app php artisan migrate
```

Smoke test: open `/` en controleer de Laravel-welkomstpagina; open `/up` en
controleer de healthpagina. Beide horen HTTP 200 te geven. `docker compose ps`
hoort app en db als `healthy` te tonen. Er is geen loginpagina of testdata nodig.

Optioneel eenmalig testdata toevoegen:

```sh
docker compose exec app php artisan db:seed
```

De bestaande seeder maakt `test@example.com`; herhaald uitvoeren kan een unieke
email-conflict geven. Seeding is daarom niet automatisch. Laravel-migraties en
seeders vervangen een SQL-importbestand en houden het schema bij de broncode.
Voor toekomstige achtergrondtaken kun je handmatig een worker starten:
`docker compose exec app php artisan queue:work`. De huidige pagina heeft die
niet nodig.

Stoppen met behoud van data:

```sh
docker compose down
```

Alleen om bewust ALLE lokale database- en storage-data te wissen:

```sh
docker compose down -v
```

Een persistentiecontrole is: voeg lokaal testdata of een bestand in storage toe,
voer `docker compose down` en `docker compose up -d` uit en controleer dat ze er
nog zijn. De uitgevoerde controle staat in `VERIFICATIE.md`.

## Build en keuzes

- Dit is een development-image met de PHP/Laravel development-server, geen
  productie-webserver. Dat sluit aan bij de opdracht en de bestaande app.
- `php:8.2-cli` sluit aan bij de bestaande PHP-versie. Composer gebruikt het
  bestaande composer.lock; ontwikkelpackages blijven beschikbaar.
- Een aparte `node:22-alpine`-buildstage voert `npm ci` en `npm run build` uit.
  Alleen de frontend-assets gaan naar de PHP-image; Node en node_modules niet.
- Dependencybestanden worden voor de applicatiecode gekopieerd. Docker kan
  installatielagen hergebruiken als alleen applicatiecode verandert.
- `docker build .` bouwt de image zonder database. Migraties draaien pas bij
  het starten, wanneer Compose de database beschikbaar heeft gemaakt.
- `depends_on: service_healthy` wacht op een echte SQL-query met de appgebruiker.
  Dit voorkomt starten tegen de tijdelijke initialisatieserver. Het herstelt
  geen latere database-uitval; de app-healthcheck test alleen `/up`.
- Automatische migraties passen bij deze lokale setup met een app-instance.
  Productie en meerdere replicas vragen een afzonderlijke migratiestap.
- De app draait als `www-data`; alleen storage en bootstrap/cache zijn vooraf
  schrijfbaar gemaakt. Database- en storagevolumes bewaren runtime-data.
- Broncode zit in de reproduceerbare image en wordt voor development vanaf de
  host gekoppeld. PHP-wijzigingen vereisen geen rebuild. Aparte volumes voor
  `vendor` en `node_modules` beschermen de containerdependencies.
- Tags zoals PHP 8.2 en MySQL 8.4 ontvangen patchupdates. Lockfiles leggen
  applicatiepackages vast; voor bit-identieke images zijn ook image-digests
  nodig. Swarm valt buiten deze lokale oplevering.

## Veelvoorkomende problemen

| Probleem | Oplossing |
| --- | --- |
| Docker-engine niet bereikbaar | Start Docker Desktop en kies Linux-containers. |
| Poort 8000 bezet | Zet `APP_PORT=8001` en `APP_URL=http://localhost:8001` in `.env`; start opnieuw. |
| Sessions-tabel ontbreekt | Controleer app-logs en `migrate:status`; voer zo nodig `docker compose exec app php artisan migrate` uit. |
| MySQL access denied na wijziging wachtwoord | Een bestaand volume behoudt de oorspronkelijke MySQL-gebruiker. Herstel de bijbehorende `.env`-waarden of wijzig de gebruiker bewust in MySQL; wis niet zomaar het volume. |
| Storage permission denied | Controleer eigendom van het storage-volume; de app gebruikt www-data (uid 33). Gebruik geen chmod 777. |
| APP_KEY gewijzigd of verdwenen | Herstel de oorspronkelijke sleutel of het storage-volume; een nieuwe sleutel kan oude versleutelde data niet ontsleutelen. |
| Frontendwijziging niet zichtbaar | Bekijk `docker compose logs vite` en controleer poort 5173. |
| Database start langzaam | Bekijk `docker compose logs db`; de eerste initialisatie duurt langer dan volgende starts. |

Gebruik `.env` alleen lokaal. Deel ook geen uitvoer van `docker compose config`
zonder `--quiet`: daarin staan opgeloste wachtwoorden. `.dockerignore` houdt
lokale env-bestanden en runtime-data buiten de image. Het rootwachtwoord wordt
in de appomgeving overschreven met een lege waarde; de app gebruikt de eigen
databasegebruiker. Voor productie zijn aparte secrets, debug uit, een echte
webserver, HTTPS en een deploymentprocedure nodig.

## Oplevering

Zie `INVENTARISATIE.md` voor de projectscan en tien acceptatiecriteria, en
`VERIFICATIE.md` voor de feitelijke resultaten. De ZIP in `deliverables/` op
Laravel-rootniveau is bedoeld om handmatig in Canvas te uploaden. De ZIP bevat
geen lokale `.env`; de ontvanger volgt bovenstaande quickstart.
