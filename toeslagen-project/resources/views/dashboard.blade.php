<x-layout title="Mijn overzicht">
    <x-page-heading title="Uw overzicht, op één plek" intro="Welkom {{ auth()->user()->name }}. Bekijk uw gegevens, berekeningen en interne aanvragen." label="Mijn overzicht" />

    <section class="section"><div class="container">
        @if(session('success'))<div class="flash flash-success">{{ session('success') }}</div>@endif

        <div class="dashboard-grid">
            <section class="card"><h2>Mijn gegevens</h2><p class="small">Beheer alleen gegevens die nodig zijn voor uw voorbereiding.</p><a class="text-link" href="{{ route('mijn-gegevens') }}">Profiel bekijken →</a></section>
            <section class="card"><h2>Mijn aanvragen</h2><dl><dt>Openstaand</dt><dd>{{ $requestCounts['ingediend'] + $requestCounts['in_behandeling'] }}</dd><dt>Informatie nodig</dt><dd>{{ $requestCounts['aanvullende_informatie_nodig'] }}</dd><dt>Goedgekeurd</dt><dd>{{ $requestCounts['goedgekeurd'] }}</dd><dt>Afgewezen</dt><dd>{{ $requestCounts['afgewezen'] }}</dd></dl><a class="text-link" href="{{ route('aanvragen.index') }}">Aanvragen bekijken →</a></section>
            <section class="card"><h2>Mijn proefberekeningen</h2>@if($calculations->isEmpty())<x-empty-state title="Nog geen berekeningen">Start een proefberekening om een indicatie te krijgen.</x-empty-state>@else<ul class="compact-list">@foreach($calculations as $calculation)<li><a href="{{ route('proefberekening.resultaat', $calculation) }}">{{ config("toeslagen.allowances.{$calculation->allowance_slug}.name") }} · € {{ number_format((float) $calculation->estimated_monthly_amount, 2, ',', '.') }} per maand</a></li>@endforeach</ul>@endif<a class="text-link" href="{{ route('proefberekening') }}">Nieuwe berekening →</a></section>
        </div>

        <section class="section-block"><div class="section-heading"><h2>Recente berichten</h2></div>@forelse($recentMessages as $message)<article class="message-card"><div><strong>{{ $message->sender?->isMedewerker() ? 'Medewerker' : 'U' }}</strong><span>{{ $message->created_at->format('d-m-Y H:i') }}</span></div><p>{{ $message->body }}</p></article>@empty<x-empty-state title="Nog geen berichten">Berichten over uw aanvragen verschijnen hier.</x-empty-state>@endforelse</section>

        <div class="section-heading"><h2>Ontdek de toeslagen</h2><a class="text-link" href="{{ route('toeslagenoverzicht') }}">Bekijk alles →</a></div><div class="card-grid">@foreach($allowances as $slug => $item)<x-allowance-card :slug="$slug" :item="$item" />@endforeach</div>
    </div></section>
</x-layout>
