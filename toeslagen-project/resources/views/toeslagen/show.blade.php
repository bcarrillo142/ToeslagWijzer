<x-layout :title="$item['name'].' 2026'">
<x-page-heading :title="$item['name']" :intro="$item['intro']" label="Voorwaarden en informatie · 2026" />
<div class="container detail-grid section">
    <article class="prose"><a class="text-link" href="{{ route('toeslagenoverzicht') }}">← Alle toeslagen</a>
    @foreach($item['sections'] as $heading => $paragraphs)<section><h2>{{ $heading }}</h2>@foreach($paragraphs as $paragraph)<p>{{ $paragraph }}</p>@endforeach</section>@endforeach
    <x-sources :sources="$item['sources']" /></article>
    <aside class="detail-sidebar"><div class="card"><span class="tag">Toeslagjaar 2026</span><h2>Wat betekent dit voor u?</h2><p>Een proefberekening helpt u een indicatie te krijgen. Onze eigen rekenhulp is nog in ontwikkeling.</p><x-button :href="route('proefberekening', ['toeslag' => $slug])">Naar proefberekening</x-button><p class="small">Een indicatie is geen officiële beschikking.</p></div><x-notice title="Zelfstandig schoolproject"><p>ToeslagWijzer is geen overheidsdienst. Een interne aanvraag wordt niet bij Dienst Toeslagen ingediend.</p></x-notice></aside>
</div></x-layout>
