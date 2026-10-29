# Toeslagenproject

Dit Laravel 12-beroepsproject gebruikt Docker Compose als standaard
developmentomgeving. Nieuwe groepsleden hebben lokaal alleen Git en Docker
Desktop (of Docker Engine met Compose v2) nodig. PHP, Composer, Node, npm en
MySQL/XAMPP draaien in containers.

## Eerste keer starten

Werk je op Windows met VS Code? Volg dan de
[stap-voor-staphandleiding in de hoofd-README](../README.md#stap-voor-stap-starten-in-vs-code-windows).

Clone de repository en ga naar de Laravel-root:

```sh
git clone https://gitlabsrv05.stichtingpraktijkleren.nl/oitsdo24u/beroepsproject_p7/Beroepsproject-P7-groep-6.git
cd Beroepsproject-P7-groep-6/toeslagen-project
```

Maak daarna je lokale environmentbestand. Dit bestand wordt door Git genegeerd.

PowerShell:

```powershell
Copy-Item .env.example .env
```

Linux/macOS:

```sh
cp .env.example .env
```

Start de volledige ontwikkelomgeving:

```sh
docker compose up --build
```

Open http://localhost:8000. De eerste start kan enkele minuten duren doordat
Docker images en dependencies downloadt. MySQL wordt gecontroleerd voordat
Laravel start en de Laravel-migraties worden automatisch uitgevoerd.

De waarden in `.env.example` zijn uitsluitend lokale developmentcredentials.
Gebruik ze nooit voor productie. Als `.env` al bestaat, behoud dat bestand en
de bestaande `APP_KEY`.

## Smoke test

Controleer na het starten stap voor stap of de Docker-omgeving werkt.

1. Open http://localhost:8000. De Laravel-pagina moet zonder foutmelding laden.
2. Open http://localhost:8000/up. Deze healthpagina moet bereikbaar zijn.
3. Bekijk de status van de services:

   ```sh
   docker compose ps
   ```

   Het verwachte resultaat is:

   - `app` staat op `Up` en `healthy`;
   - `db` staat op `Up` en `healthy`;
   - `vite` staat op `Up` en publiceert poort 5173.

4. Controleer de Laravel-migraties:

   ```sh
   docker compose exec app php artisan migrate:status
   ```

   De migraties voor users, cache en jobs moeten in de kolom `Status` als
   `Ran` worden weergegeven.

Als een service niet draait of niet healthy wordt, bekijk dan de logs met
`docker compose logs -f app`, `docker compose logs -f db` of
`docker compose logs -f vite`.

## Dagelijks werken

De Laravel-broncode is vanaf de host gekoppeld aan de app-container. Wijzigingen
in PHP, Blade, routes en configuratie zijn direct beschikbaar zonder een image
opnieuw te bouwen. Vite draait als aparte service en ververst frontendwijzigingen
via HMR op poort 5173.

`vendor` en `node_modules` staan in aparte Docker-volumes. De hostkoppeling kan
de containerdependencies daardoor niet overschrijven en deze grote mappen komen
niet op de host terecht. Bij het starten controleert Composer de PHP-packages en
de Vite-service controleert de npm-packages.

Normaal starten op de achtergrond:

```sh
docker compose up -d
```

Na wijzigingen aan `Dockerfile`, `composer.lock`, `package-lock.json` of de
Compose-configuratie bouw je opnieuw:

```sh
docker compose up --build -d
```

Status en logs bekijken:

```sh
docker compose ps
docker compose logs -f
docker compose logs -f app
docker compose logs -f vite
docker compose logs -f db
```

Stoppen met behoud van database, storage en dependencies:

```sh
docker compose down
```

## Laravel, Composer en npm gebruiken

Voer Artisan in de app-container uit:

```sh
docker compose exec app php artisan about
docker compose exec app php artisan migrate
docker compose exec app php artisan migrate:status
docker compose exec app php artisan test
```

Composer is ook in de app-container beschikbaar:

```sh
docker compose exec app composer install
docker compose exec app composer require vendor/package
docker compose exec app composer update vendor/package
```

Een Composer-opdracht kan `composer.json` en `composer.lock` op de host wijzigen.
Commit beide bestanden wanneer de dependencywijziging bij het project hoort.

Vite draait standaard mee. Bekijk de Vite-uitvoer met:

```sh
docker compose logs -f vite
```

Voer losse npm-opdrachten uit in de Vite-container:

```sh
docker compose exec vite npm install
docker compose exec vite npm install package-name
docker compose exec vite npm run build
```

Een npm-installatie kan `package.json` en `package-lock.json` op de host wijzigen.
De map `node_modules` blijft in het Docker-volume.

## Database, migrations en seeders

MySQL is binnen het Docker-netwerk bereikbaar als `db:3306`. De databasepoort
wordt niet op de host gepubliceerd. Databasegegevens blijven opgeslagen in het
volume `mysql_data`.

Migraties draaien automatisch bij iedere start. Handmatige opdrachten:

```sh
docker compose exec app php artisan migrate
docker compose exec app php artisan db:seed
docker compose exec app php artisan migrate:fresh --seed
```

`migrate:fresh --seed` verwijdert alle tabellen en data in de lokale database.
Gebruik dit alleen wanneer je die lokale gegevens bewust wilt vervangen.

## Poorten en services

| Service | Functie | Adres |
| --- | --- | --- |
| `app` | Laravel/PHP 8.2 | http://localhost:8000 |
| `vite` | Frontend development en HMR | http://localhost:5173 |
| `db` | MySQL 8.4 | Alleen intern: `db:3306` |

Laravel en MySQL hebben healthchecks. Controleer ze met `docker compose ps`.
De Laravel-healthpagina staat op http://localhost:8000/up.

Als poort 8000 of 5173 bezet is, pas dan in je lokale `.env` `APP_PORT` of
`VITE_PORT` aan. Pas bij een andere app-poort ook `APP_URL` aan. HMR verwacht
standaard `localhost`; voor development vanaf een andere machine moet
`VITE_HMR_HOST` in de Compose-configuratie passend worden ingesteld.

## Persistente volumes

- `mysql_data` bewaart de MySQL-database.
- `app_storage` bewaart Laravel-storage, logs en een automatisch gegenereerde
  lokale APP_KEY wanneer `.env` geen sleutel bevat.
- `vendor_data` bewaart Composer-packages buiten de host-bindmount.
- `node_modules_data` bewaart npm-packages buiten de host-bindmount.

Containers stoppen of opnieuw bouwen verwijdert deze data niet. Om bewust alle
lokale Docker-data van dit project te verwijderen:

```sh
docker compose down -v
```

Daarna maakt `docker compose up --build` een volledig nieuwe lokale omgeving.
Dit verwijdert de lokale database en storage definitief.

## Architectuur

```mermaid
flowchart LR
    Browser -->|localhost:8000| App[Laravel app]
    Browser -->|HMR localhost:5173| Vite[Vite service]
    App -->|db:3306| DB[MySQL]
    App --> Storage[(app_storage)]
    App --> Vendor[(vendor_data)]
    Vite --> Modules[(node_modules_data)]
    DB --> Database[(mysql_data)]
```

De Dockerfile blijft zelfstandig een complete image bouwen. De eerste stage
bouwt de frontend met Node; de tweede stage installeert PHP- en Composer-packages
en bevat de gebouwde assets. Compose legt voor development de broncode over die
image heen en start daarnaast Vite.

## Veelvoorkomende problemen

**Docker-engine niet bereikbaar:** start Docker Desktop en controleer dat
Linux-containers actief zijn.

**Poort is al bezet:** wijzig `APP_PORT` of `VITE_PORT` in `.env` en start de
services opnieuw.

**Frontend laadt niet:** controleer `docker compose logs vite` en controleer of
poort 5173 bereikbaar is. Start zo nodig `docker compose up -d vite`.

**Dependencies lopen achter:** voer `docker compose exec app composer install`
of `docker compose exec vite npm install` uit.

**MySQL meldt access denied nadat credentials zijn aangepast:** een bestaand
MySQL-volume behoudt de oorspronkelijke gebruiker en wachtwoorden. Herstel de
oude lokale waarden of reset bewust alle volumes met `docker compose down -v`.

Aanvullende opdrachtinformatie staat in
[docs/INVENTARISATIE.md](docs/INVENTARISATIE.md) en eerdere testresultaten in
[docs/VERIFICATIE.md](docs/VERIFICATIE.md). De fase-5-testen, beveiligingskeuzes
en officiële bronnen staan in [docs/FASE-5.md](docs/FASE-5.md).
