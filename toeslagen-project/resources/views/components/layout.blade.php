@props(['title' => 'Toeslagen begrijpelijk uitgelegd'])
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="ToeslagWijzer: begrijpelijke informatie over Nederlandse toeslagen voor 2026. Een zelfstandig, educatief schoolproject.">
    <title>{{ $title }} | ToeslagWijzer</title>
    <link rel="icon" type="image/png" href="{{ asset('images/toeslagwijzer.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<a class="skip-link" href="#inhoud">Ga naar de inhoud</a>
<div class="project-bar"><div class="container">Zelfstandig schoolproject · Geen officiële overheidsdienst</div></div>
<header class="site-header">
    <div class="container header-content">
        <a class="brand" href="{{ route('home') }}" aria-label="ToeslagWijzer, naar de homepage">
            <img src="{{ asset('images/toeslagwijzer.png') }}" alt="" width="40" height="40">
            <span><strong>Toeslag<span class="brand-accent">Wijzer</span></strong><small>Inzicht begint hier</small></span>
        </a>
        <nav class="desktop-nav" aria-label="Hoofdnavigatie"><x-navigation /></nav>
        <details class="mobile-menu">
            <summary>Menu</summary>
            <nav aria-label="Mobiele navigatie"><x-navigation /></nav>
        </details>
    </div>
</header>
<main id="inhoud" tabindex="-1">{{ $slot }}</main>
<footer class="site-footer">
    <div class="container footer-grid">
        <div><strong class="footer-brand">ToeslagWijzer</strong><p>Meer overzicht. Beter voorbereid.</p><p>Een educatief project van groep 6.<br>Wij zijn geen onderdeel van de overheid.</p></div>
        <nav aria-label="Footernavigatie"><strong>Ontdek</strong><a href="{{ route('toeslagenoverzicht') }}">Alle toeslagen</a><a href="{{ route('faq') }}">Veelgestelde vragen</a><a href="{{ route('over') }}">Over ToeslagWijzer</a><a href="{{ route('privacy') }}">Privacy en gegevens</a></nav>
        <div><strong>Goed om te weten</strong><p>Alleen Dienst Toeslagen stelt uw officiële recht en bedrag vast. Een aanvraag binnen ToeslagWijzer wordt niet naar de overheid verstuurd.</p><a href="https://www.belastingdienst.nl/wps/wcm/connect/nl/toeslagen/">Naar Dienst Toeslagen →</a></div>
    </div>
    <div class="container footer-bottom">Informatie voor toeslagjaar 2026 · Geen DigiD nodig bij ToeslagWijzer</div>
</footer>
</body>
</html>
