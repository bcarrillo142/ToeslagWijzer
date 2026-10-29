# Fase 5 — testen, beveiliging en bronnen

## Uitgevoerde controles

De volledige Laravel-test-suite is uitgevoerd:

```sh
docker compose exec app php artisan test --no-ansi
```

Resultaat: **7 tests geslaagd, 24 assertions**.

De tests controleren onder andere:

- registratie en veilige wachtwoordhashing;
- afscherming van dashboard, profiel en aanvragen;
- profiel- en partnergegevens;
- opslag van proefberekeningen;
- opslag van interne aanvragen;
- blokkeren van toegang tot een aanvraag van een andere gebruiker.

## Veiligheidskeuzes

- Wachtwoorden worden door Laravel gehasht.
- POST-, PUT- en DELETE-formulieren gebruiken CSRF-bescherming.
- Privé-routes gebruiken `auth`-middleware.
- Aanvragen en proefberekeningen worden via de ingelogde gebruiker opgehaald.
- De applicatie vraagt geen DigiD, BSN of officiële overheidsinlog.
- De eigen proefberekening toont geen bedrag zolang de officiële regels niet volledig en controleerbaar zijn geïmplementeerd.

## Officiële bronnen

De informatiepagina’s verwijzen naar Dienst Toeslagen. Controleer bedragen en voorwaarden altijd opnieuw op de officiële website, omdat regels per toeslagjaar kunnen wijzigen.

- [Zorgtoeslag — Dienst Toeslagen](https://www.belastingdienst.nl/wps/wcm/connect/nl/zorgtoeslag/)
- [Huurtoeslag — Dienst Toeslagen](https://www.belastingdienst.nl/wps/wcm/connect/nl/huurtoeslag/)
- [Kinderopvangtoeslag — Dienst Toeslagen](https://www.belastingdienst.nl/wps/wcm/connect/nl/kinderopvangtoeslag/)
- [Kindgebonden budget — Dienst Toeslagen](https://www.belastingdienst.nl/wps/wcm/connect/nl/kindgebonden-budget/kindgebonden-budget)
- [Toeslagen aanvragen — Dienst Toeslagen](https://www.belastingdienst.nl/wps/wcm/connect/bldcontentnl/belastingdienst/prive/toeslagen/aanvragen/)

## Nog open voor een volgende versie

- actuele officiële rekenregels volledig modelleren per toeslagjaar;
- aanvullende geautomatiseerde browser- en responsive tests;
- e-mail voor account- en wachtwoordherstel;
- beheerproces voor interne aanvragen.
