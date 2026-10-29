<x-layout title="Proefberekening">
    <x-page-heading title="Krijg inzicht in uw mogelijkheden" intro="Vul alleen de gegevens in die voor uw gekozen toeslag relevant zijn." label="Proefberekening · 2026" />
    <section class="section"><div class="container">
        <x-notice title="Een indicatie, geen officiële beschikking"><p>Deze versie slaat uw invoer veilig op, maar berekent geen bedrag. Alleen Dienst Toeslagen stelt uw officiële recht en bedrag vast.</p></x-notice>
        @if($errors->any())<div class="flash flash-error"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        @if($selected)
            <div class="form-card"><div class="step-label">Stap 2 · Gegevens</div><h2>{{ $selected['name'] }}</h2>
                <form class="form-grid two-columns" method="POST" action="{{ route('proefberekening.store') }}">
                    @csrf <input type="hidden" name="allowance_slug" value="{{ $selectedSlug }}">
                    <label>Uw inkomen per jaar<input type="number" name="income" min="0" required value="{{ old('income') }}" placeholder="Bijvoorbeeld 24000"></label>
                    <label>Inkomen toeslagpartner per jaar<input type="number" name="partner_income" min="0" value="{{ old('partner_income') }}" placeholder="0 als dat niet van toepassing is"></label>
                    @if($selectedSlug === 'huurtoeslag')<label>Rekenhuur per maand<input type="number" name="rent" min="0" step="0.01" required value="{{ old('rent') }}"></label>@endif
                    @if($selectedSlug === 'kinderopvangtoeslag')<label>Opvanguren per maand<input type="number" name="childcare_hours" min="0" step="0.5" required value="{{ old('childcare_hours') }}"></label>@endif
                    @if(in_array($selectedSlug, ['kinderopvangtoeslag', 'kindgebonden-budget'], true))<label>Aantal kinderen<input type="number" name="children" min="0" max="20" required value="{{ old('children') }}"></label>@endif
                    <button class="button button-primary" type="submit">Invoer opslaan en resultaat bekijken</button>
                </form>
            </div>
        @else
            <div class="section-heading"><h2>Kies een toeslag</h2></div>
            <div class="card-grid">@foreach($allowances as $slug => $item)<article class="card"><span class="tag">{{ $item['category'] }}</span><h3>{{ $item['name'] }}</h3><p>{{ $item['intro'] }}</p><a class="text-link" href="{{ route('proefberekening', ['toeslag' => $slug]) }}">Start deze proefberekening →</a></article>@endforeach</div>
        @endif
        <div class="actions"><x-button href="https://www.belastingdienst.nl/wps/wcm/connect/nl/toeslagen/content/hulpmiddel-proefberekening-toeslagen">Naar de officiële proefberekening →</x-button></div>
    </div></section>
</x-layout>
