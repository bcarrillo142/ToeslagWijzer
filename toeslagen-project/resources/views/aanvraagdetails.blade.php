<x-layout title="Aanvraagdetails">
    <x-page-heading title="Aanvraagdetails" intro="Een volledig overzicht van uw interne oefenaanvraag." label="Aanvragen" />
    <section class="section"><div class="container narrow">
        @if(session('success'))<div class="flash flash-success">{{ session('success') }}</div>@endif
        <div class="card detail-card"><span class="tag">{{ ucfirst($toeslagRequest->status) }}</span><h2>{{ config("toeslagen.allowances.{$toeslagRequest->allowance_slug}.name") }}</h2><dl><dt>Aanvraagnummer</dt><dd>#{{ $toeslagRequest->id }}</dd><dt>Toeslagjaar</dt><dd>{{ $toeslagRequest->benefit_year }}</dd><dt>Aanvraagdatum</dt><dd>{{ $toeslagRequest->submitted_at?->format('d-m-Y H:i') }}</dd><dt>Opmerking</dt><dd>{{ $toeslagRequest->data['notes'] ?: 'Geen opmerking toegevoegd.' }}</dd></dl></div>
        <a class="text-link" href="{{ route('aanvragen.index') }}">← Terug naar mijn aanvragen</a>
    </div></section>
</x-layout>
