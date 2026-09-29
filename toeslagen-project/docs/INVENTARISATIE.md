# Inventarisatie en acceptatiecriteria

## Projectscan

Dit is het toeslagenproject van beroepsproject P7, groep 6. Het doel is een
webapplicatie in Laravel te ontwikkelen binnen het domein toeslagen. De huidige
repository vormt daarvoor de technische basis en maakt de applicatie
reproduceerbaar en gezamenlijk ontwikkelbaar met Docker.

De Laravel-root is `toeslagen-project/`: daar staan `artisan` en
`composer.json`. De huidige code bevat de Laravel-welkomstpagina op `/`, een
User-model, een UserFactory, een DatabaseSeeder met een testgebruiker en de
standaard database-migraties voor gebruikers, cache, sessies en jobs. Daarmee
zijn een webinterface, gebruikersgegevens en databaseopslag aantoonbaar als
basisfunctionaliteit aanwezig.

Concrete typen gebruikers of gebruikersrollen zijn in de huidige code en
documentatie nog niet vastgelegd. Ook concrete toeslagenberekeningen,
aanvraagprocessen en andere domeinfunctionaliteit zijn nog niet aantoonbaar
uitgewerkt. Daarom worden die hier niet als bestaande of geplande
kernfunctionaliteit genoemd. De huidige ontwikkelfase richt zich aantoonbaar op
de technische Laravel-basis, gebruikersdata, persistente opslag en een gedeelde
Docker-developmentomgeving.

### Architectuur en afhankelijkheden

| Onderdeel | Gevonden configuratie |
| --- | --- |
| Backend | Laravel 12.69.2 volgens composer.lock, PHP ^8.2 |
| PHP-packages | Composer 2, vastgelegd in composer.lock |
| Frontend | Blade, Vite 7, Tailwind CSS 4, Axios; Node 22 voor build en HMR |
| Database | MySQL 8.4, database toeslagen, interne hostname db |
| Sessies/cache | Database-tabellen sessions, cache en cache_locks |
| Queue | Database-driver; jobs worden pas verwerkt met een queue-worker |
| Mail | Log-driver; geen externe SMTP-service nodig |
| Storage | Laravel lokale/private opslag en publieke opslag |
| Niet nodig voor huidige pagina | Redis, zoekserver, externe API, mailcatcher |

Zonder Docker vereist de standaardworkflow lokaal PHP, Composer, Node/npm en
een bereikbare database. Na het instellen van `.env`: `composer install`,
`php artisan key:generate` (alleen bij een ontbrekende sleutel),
`php artisan migrate`, `npm install` en `composer run dev`. Het huidige
`DB_HOST=db` is specifiek voor het Docker-netwerk; lokale PHP heeft een lokaal
bereikbare databasehost nodig. Het bestaande Composer-setupscript doet deze
stappen deels automatisch, maar genereert ook een sleutel en is daarom niet
gebruikt op de bestaande configuratie.

In Docker bouwt Node de CSS/JS; een aparte Vite-service levert HMR tijdens
development. De PHP-image installeert Composer-packages en de pdo_mysql- en
zip-extensies. De app start pas na een geslaagde databasecheck.
Het entrypoint voert migraties uit en start de Laravel development-server.
De publieke storage-link wordt tijdens de image-build gemaakt. Voor de huidige
welkomstpagina is geen seeddata nodig. De bestaande DatabaseSeeder maakt
optioneel een testgebruiker.

### Poorten, configuratie en data

De browser gebruikt `http://localhost:8000`; Vite/HMR gebruikt poort 5173.
MySQL gebruikt intern `db:3306`. `/up` is de Laravel-healthcheck.
Een optionele `APP_PORT` wijzigt de hostpoort; pas dan ook `APP_URL` aan.

`.env` bevat de lokale configuratie: APP_KEY, APP_URL en de DB-variabelen zijn
de belangrijkste waarden. `.env.example` bevat dezelfde basisvariabelen met
een lege sleutel en voorbeeldwachtwoorden. Beide wachtwoorden moeten lokaal
worden gekozen. Er worden geen lokale secrets in de image gekopieerd.

`mysql_data` bewaart tabellen, gebruikers, sessies, cache en jobs. `app_storage`
bewaart uploads, logs, bestandscache en eventueel de automatisch gegenereerde
lokale applicatiesleutel. Deze volumes overleven opnieuw bouwen, herstarten en
`docker compose down`. `down -v` verwijdert ze wel. Frontend-assets zijn onderdeel
van de image en hoeven geen volume te krijgen. Er is nog geen uploadscherm;
het volume bereidt de bestaande Laravel-opslag voor op toekomstig gebruik.
`vendor_data` en `node_modules_data` houden dependencies buiten de host-bindmount.

## Acceptatiecriteria

Deze checklist is opgesteld voor de uitbreiding van de bestaande Docker-setup.
De concrete testresultaten staan in VERIFICATIE.md.

1. Na het eenmalig kopieren en instellen van `.env` start
   `docker compose up --build` de applicatie zonder handmatige migraties.
2. De rootpagina `/` en de healthcheck `/up` geven HTTP 200 terug.
3. App en database tonen `healthy` in `docker compose ps`.
4. Een schone database krijgt automatisch alle drie bestaande migraties,
   inclusief de sessions-tabel.
5. Databasedata en een bestand in storage blijven behouden na het opnieuw
   aanmaken van de containers zonder volumes te verwijderen.
6. `.env` wordt genegeerd, niet door Git gevolgd en niet in de image opgenomen;
   `.env.example` bevat geen echte secrets en kan wel in Git.
7. PHP- en frontend-dependencies worden via lockfiles geinstalleerd; een
   frontendmanifest is aanwezig in de gebouwde image.
8. Een ontbrekende APP_KEY wordt lokaal gegenereerd en blijft stabiel in het
   storage-volume; een aangeleverde APP_KEY wordt behouden.
9. De README beschrijft installatie, poorten, logs, stoppen, migraties/seeding,
   persistentie, troubleshooting en minimaal vijf technische keuzes.
10. Een overdraagbare ZIP bevat projectcode, Docker-configuratie en documentatie,
    maar geen `.env`, Git-map, vendor, node_modules of lokale runtime-data.
