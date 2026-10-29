<x-layout title="Mijn aanvragen">
    <x-page-heading title="Mijn aanvragen" intro="Bekijk uw interne oefenaanvragen en de status ervan." label="Aanvragen" />
    <section class="section requests-section"><div class="container">
        <div class="requests-toolbar">
            <div><p class="eyebrow eyebrow-dark">Overzicht</p><h2>Uw aanvragen</h2><p class="small">{{ $requests->count() }} {{ $requests->count() === 1 ? 'aanvraag' : 'aanvragen' }} opgeslagen</p></div>
            <a class="button button-primary" href="{{ route('aanvragen.nieuw') }}"><span aria-hidden="true">+</span> Nieuwe aanvraag</a>
        </div>
        @if($requests->isEmpty())
            <div class="empty-panel"><x-empty-state title="Nog geen aanvragen">Uw interne aanvragen verschijnen hier nadat u een aanvraag hebt opgeslagen.</x-empty-state><a class="button button-primary" href="{{ route('aanvragen.nieuw') }}">Eerste aanvraag starten</a></div>
        @else
            <div class="table-card requests-card"><div class="table-card-heading"><div><h2>Overzicht aanvragen</h2><p>Alleen zichtbaar voor u.</p></div><span class="tag">Toeslagjaar 2026</span></div><div class="table-scroll"><table><thead><tr><th>Nummer</th><th>Toeslag</th><th>Aanvraagdatum</th><th>Status</th><th class="table-action"></th></tr></thead><tbody>@foreach($requests as $request)<tr><td data-label="Nummer"><span class="request-number">#{{ $request->id }}</span></td><td data-label="Toeslag"><strong>{{ config("toeslagen.allowances.{$request->allowance_slug}.name") }}</strong></td><td data-label="Aanvraagdatum">{{ $request->submitted_at?->format('d-m-Y') }}</td><td data-label="Status"><span class="status-badge status-{{ $request->status }}">{{ ucfirst($request->status) }}</span></td><td class="table-action"><a class="text-link" href="{{ route('aanvragen.details', $request) }}">Bekijken <span aria-hidden="true">→</span></a></td></tr>@endforeach</tbody></table></div></div>
        @endif
    </div></section>
</x-layout>
