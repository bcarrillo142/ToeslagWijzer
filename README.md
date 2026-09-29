# Beroepsproject P7 – Toeslagenproject

Dit is het beroepsproject van groep 6. De applicatie wordt gebouwd met Laravel
12, PHP 8.2, MySQL 8.4, Vite en Tailwind CSS.

Docker Compose is de standaard developmentomgeving. Daardoor hoeven
groepsleden PHP, Composer, Node, npm en MySQL/XAMPP niet lokaal te installeren.
Alleen Git en Docker Desktop (of Docker Engine met Compose v2) zijn nodig.

De Laravel-root staat in [`toeslagen-project/`](toeslagen-project/). Voer alle
Docker- en Laravel-commando's vanuit die map uit.

## Snel starten

Clone de repository en open de Laravel-root:

```sh
git clone https://gitlabsrv05.stichtingpraktijkleren.nl/oitsdo24u/beroepsproject_p7/Beroepsproject-P7-groep-6.git
cd Beroepsproject-P7-groep-6/toeslagen-project
```

Maak een lokale `.env` op basis van het voorbeeld.

PowerShell:

```powershell
Copy-Item .env.example .env
```

Linux/macOS:

```sh
cp .env.example .env
```

Start daarna de ontwikkelomgeving:

```sh
docker compose up --build
```

Open vervolgens http://localhost:8000.

Bij de eerste start worden de benodigde images en dependencies gedownload.
Docker start Laravel, Vite en MySQL. De database wordt gecontroleerd en de
Laravel-migraties worden automatisch uitgevoerd.

## Services

| Service | Functie | Adres |
| --- | --- | --- |
| `app` | Laravel-applicatie met PHP 8.2 | http://localhost:8000 |
| `vite` | Frontendontwikkeling en HMR | http://localhost:5173 |
| `db` | MySQL 8.4 | Intern bereikbaar via `db:3306` |

De database, Laravel-storage, Composer-packages en npm-packages worden bewaard
in Docker-volumes. PHP- en Blade-wijzigingen zijn direct zichtbaar. Vite zorgt
ervoor dat wijzigingen aan CSS en JavaScript tijdens development worden geladen.

## Veelgebruikte commando's

Voer deze commando's uit vanuit `toeslagen-project/`.

```sh
# Starten op de achtergrond
docker compose up -d

# Status bekijken
docker compose ps

# Alle logs volgen
docker compose logs -f

# Stoppen met behoud van data
docker compose down

# Laravel-commando uitvoeren
docker compose exec app php artisan about

# Migratiestatus bekijken
docker compose exec app php artisan migrate:status

# Tests uitvoeren
docker compose exec app php artisan test

# Composer gebruiken
docker compose exec app composer install

# npm gebruiken
docker compose exec vite npm install
```

Alle lokale Docker-data, waaronder de database, bewust verwijderen:

```sh
docker compose down -v
```

Dit verwijdert de lokale database en storage. Gebruik dit commando alleen als
je echt met een lege omgeving wilt beginnen.

## Documentatie

- [Volledige ontwikkelhandleiding](toeslagen-project/README.md)
- [Docker-handleiding](toeslagen-project/docs/DOCKER.md)
- [Projectinventarisatie en acceptatiecriteria](toeslagen-project/docs/INVENTARISATIE.md)
- [Docker-verificatieresultaten](toeslagen-project/docs/VERIFICATIE.md)

## Veiligheid

Het lokale `.env`-bestand wordt niet door Git gevolgd. Commit nooit echte
wachtwoorden, API-keys of productiecredentials. `.env.example` bevat alleen
lokale voorbeeldinstellingen waarmee een nieuwe developer kan starten.
