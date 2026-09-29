<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Toeslagenwijzer</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<header class="site-header"><div class="container header-content">
    <a class="brand" href="{{ route('home') }}"><b>T</b><span><strong>Toeslagenwijzer</strong><small>Informatie over toeslagen</small></span></a>
    <a href="#soorten">Bekijk alle toeslagen</a>
</div></header>
<main>
    <section class="hero"><div class="container hero-grid">
        <div><span class="eyebrow">Eenvoudig uitgelegd</span><h1>Welke toeslag past bij uw situatie?</h1>
            <p>Toeslagen zijn bijdragen van de overheid voor bepaalde kosten, zoals uw zorgverzekering, huur, kinderen of kinderopvang. Bekijk hieronder welke toeslagen u kunt aanvragen.</p>
            <div class="buttons"><a class="button light" href="#soorten">Bekijk de toeslagen</a><a class="button outline" href="{{ route('aanvragen.nieuw') }}">Nieuwe aanvraag starten</a></div>
        </div>
        <aside><h2>Een toeslag is een voorschot</h2><p>Het bedrag wordt berekend met een schatting van uw situatie en inkomen. Geef veranderingen daarom op tijd door.</p></aside>
    </div></section>
    <section id="soorten" class="allowances"><div class="container">
        <div class="intro"><label>Vier soorten toeslagen</label><h2>Waar kunt u een bijdrage voor krijgen?</h2><p>Of u recht hebt op een toeslag hangt onder andere af van uw inkomen, vermogen en persoonlijke situatie.</p></div>
        <div class="cards">
            <article><span class="icon care">♥</span><small>Zorg</small><h3>Zorgtoeslag</h3><p>Een bijdrage voor de kosten van uw Nederlandse zorgverzekering. De hoogte hangt onder andere af van uw inkomen en toeslagpartner.</p><a href="{{ route('aanvragen.nieuw', ['toeslag' => 'zorgtoeslag']) }}">Zorgtoeslag aanvragen →</a></article>
            <article><span class="icon rent">⌂</span><small>Wonen</small><h3>Huurtoeslag</h3><p>Een bijdrage in de huurkosten. Uw inkomen, vermogen, leeftijd, huurprijs en het soort woonruimte spelen mee.</p><a href="{{ route('aanvragen.nieuw', ['toeslag' => 'huurtoeslag']) }}">Huurtoeslag aanvragen →</a></article>
            <article><span class="icon childcare">+</span><small>Opvang</small><h3>Kinderopvangtoeslag</h3><p>Een bijdrage in de kosten van geregistreerde kinderopvang. Opvanguren, uurtarief, inkomen en situatie bepalen het bedrag.</p><a href="{{ route('aanvragen.nieuw', ['toeslag' => 'kinderopvangtoeslag']) }}">Kinderopvangtoeslag aanvragen →</a></article>
            <article><span class="icon child">☺</span><small>Kinderen</small><h3>Kindgebonden budget</h3><p>Een bijdrage in de kosten voor kinderen tot 18 jaar. Inkomen, vermogen en gezinssituatie tellen mee.</p><a href="{{ route('aanvragen.nieuw', ['toeslag' => 'kindgebonden-budget']) }}">Kindgebonden budget aanvragen →</a></article>
        </div>
    </div></section>
    <section class="tips"><div class="container tips-grid"><div><label>Goed om te weten</label><h2>Houd uw gegevens actueel</h2></div><ol><li><b>Controleer uw recht</b><span>Bekijk de voorwaarden voordat u aanvraagt.</span></li><li><b>Gebruik een goede schatting</b><span>Een realistische inkomensschatting helpt terugbetalen voorkomen.</span></li><li><b>Geef wijzigingen door</b><span>Pas uw gegevens aan als uw situatie verandert.</span></li></ol></div></section>
    <section class="cta"><div class="container"><h2>Wilt u een toeslag aanvragen?</h2><p>Start een nieuwe aanvraag of bekijk uw eerdere aanvragen.</p><div class="buttons"><a class="button primary" href="{{ route('aanvragen.nieuw') }}">Nieuwe aanvraag</a><a class="button secondary" href="{{ route('aanvragen.index') }}">Mijn aanvragen bekijken</a></div></div></section>
</main>
<footer><div class="container footer-content"><p>Toeslagenwijzer — Beroepsproject P7, groep 6</p><p>Houd uw gegevens actueel.</p></div></footer>
</body>
</html>
