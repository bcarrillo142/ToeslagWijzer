@props(['sources'])
<section class="sources" aria-label="Officiële bronnen"><h2>Officiële bronnen</h2><p>Toeslagjaar 2026 · Gecontroleerd op 27 oktober 2026</p><ul>@foreach($sources as $label => $url)<li><a href="{{ $url }}">{{ $label }} →</a></li>@endforeach</ul><p>Dit is een samenvatting. Lees de officiële voorwaarden voor uw eigen situatie.</p></section>
