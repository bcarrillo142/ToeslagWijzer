<x-layout title="Resultaat proefberekening">
    <x-page-heading title="Uw proefberekening" intro="Uw gegevens zijn opgeslagen als persoonlijke indicatie." label="Resultaat · 2026" />
    <section class="section"><div class="container narrow">
        <x-notice title="Geen bedrag berekend"><p>{{ $calculation->explanation }}</p><p>Gebruik voor een actuele bedraginschatting de officiële proefberekening van Dienst Toeslagen.</p></x-notice>
        <div class="card"><span class="tag">{{ config("toeslagen.allowances.{$calculation->allowance_slug}.category") }}</span><h2>{{ config("toeslagen.allowances.{$calculation->allowance_slug}.name") }}</h2><p><strong>Toeslagjaar:</strong> {{ $calculation->benefit_year }}</p><p><strong>Status:</strong> Indicatie opgeslagen, bedrag niet berekend</p><h3>Gebruikte gegevens</h3><ul>@foreach($calculation->inputs as $key => $value)<li>{{ ucfirst(str_replace('_', ' ', $key)) }}: {{ $value }}</li>@endforeach</ul></div>
        <div class="actions"><x-button href="{{ route('aanvragen.nieuw', ['toeslag' => $calculation->allowance_slug]) }}">Interne aanvraag starten</x-button><x-button href="{{ route('dashboard') }}" variant="secondary">Terug naar mijn overzicht</x-button></div>
    </div></section>
</x-layout>
