# Beroepsproject P7 – Toeslagenproject

Dit is het beroepsproject van groep 6. De applicatie wordt gebouwd met Laravel
12, PHP 8.2, MySQL 8.4, Vite en Tailwind CSS.

Docker Compose is de standaard developmentomgeving. Daardoor hoeven
groepsleden PHP, Composer, Node, npm en MySQL/XAMPP niet lokaal te installeren.
Alleen Git en Docker Desktop (of Docker Engine met Compose v2) zijn nodig.

De Laravel-root staat in [`toeslagen-project/`](toeslagen-project/). Voer alle
Docker- en Laravel-commando's vanuit die map uit.

## Stap voor stap starten in VS Code (Windows)

### Stap 1: Start Docker Desktop

Open **Docker Desktop** via het Windows-startmenu. Wacht totdat Docker aangeeft
dat de engine draait. Gebruik Linux-containers.

Je hoeft PHP, Composer, Node, npm of MySQL niet apart te installeren.

### Stap 2: Open het project in VS Code

Open in VS Code de map **Beroepsproject-P7-groep-6** via **File > Open Folder**.
Heb je het project al geopend? Dan kun je direct naar stap 3.

### Stap 3: Open de terminal en ga naar de projectmap

Kies in VS Code **Terminal > New Terminal**. Gebruik een PowerShell-terminal.
Voer vanuit de repositorymap dit commando uit:

```powershell
cd toeslagen-project
```

Staat je terminal al in `toeslagen-project`? Dan hoef je dit commando niet opnieuw
uit te voeren. Alle volgende commando's voer je vanuit die map uit.

### Stap 4: Maak het configuratiebestand aan

Voer dit commando uit. Het kopieert de voorbeeldconfiguratie alleen als `.env`
nog niet bestaat, zodat je bestaande instellingen behouden blijven:

```powershell
if (!(Test-Path .env)) { Copy-Item .env.example .env }
```

### Stap 5: Start het project

```powershell
docker compose up --build -d
```

De eerste start kan enkele minuten duren: Docker downloadt de benodigde images
en dependencies en bouwt de applicatie. Met `-d` blijven de containers op de
achtergrond draaien, ook als je de terminal sluit.

Laravel, MySQL en Vite starten automatisch mee. De database-migraties worden
ook automatisch uitgevoerd. Je hoeft dus geen apart `php artisan serve` of
`npm run dev` te starten.

### Stap 6: Open de website

Ga in je browser naar **http://localhost:8000**.

Controleer eventueel de status met:

```powershell
docker compose ps
```

De services `app`, `db` en `vite` moeten draaien. Bij `app` en `db` verschijnt
na het opstarten de status `healthy`.

### De volgende keer starten

Start Docker Desktop, open een terminal in `toeslagen-project` en voer uit:

```powershell
docker compose up -d
```

Open daarna opnieuw http://localhost:8000.

### Het project stoppen

Voer vanuit `toeslagen-project` uit:

```powershell
docker compose down
```

Je database en opgeslagen bestanden blijven behouden.

### De website opent niet

- Controleer of Docker Desktop draait.
- Controleer of je terminal in `toeslagen-project` staat.
- Wacht bij de eerste start even totdat de services klaar zijn.
- Bekijk de foutmeldingen met:

```powershell
docker compose logs -f
```

Met `Ctrl+C` stop je het volgen van de logs; de containers blijven draaien.
Meer oplossingen staan in [de ontwikkelhandleiding](toeslagen-project/README.md#veelvoorkomende-problemen).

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
