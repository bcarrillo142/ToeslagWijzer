<x-layout title="Proefberekening">
    <x-page-heading title="Indicatieve toeslagberekening" intro="Vul alleen gegevens in die voor de gekozen toeslag nodig zijn." label="Proefberekening · 2026" />
    <section class="section"><div class="container">
        <x-notice title="Belangrijk"><p>Dit is een indicatieve berekening. Alleen Dienst Toeslagen kan officieel bepalen of u recht hebt op toeslag.</p></x-notice>
        @if($errors->any())<div class="flash flash-error"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        @if($selected)
            <div class="form-card"><div class="step-label">Gegevens voor {{ $selected['name'] }}</div><h2>Uw situatie</h2>
                <form class="form-grid two-columns" method="POST" action="{{ route('proefberekening.store') }}">
                    @csrf <input type="hidden" name="allowance_slug" value="{{ $selectedSlug }}"><input type="hidden" name="benefit_year" value="2026">
                    <label>Geschat toetsingsinkomen per jaar<input type="number" name="income" min="0" required value="{{ old('income') }}" placeholder="Bijvoorbeeld 24000"></label>
                    <label>Heeft u een toeslagpartner?<select name="has_partner"><option value="0" @selected(!old('has_partner'))>Nee</option><option value="1" @selected(old('has_partner') === '1')>Ja</option></select></label>
                    <label>Inkomen toeslagpartner per jaar<input type="number" name="partner_income" min="0" value="{{ old('partner_income', 0) }}"></label>
                    <label>Uw vermogen op 1 januari 2026<input type="number" name="assets" min="0" value="{{ old('assets', 0) }}"></label>
                    <label>Vermogen toeslagpartner<input type="number" name="partner_assets" min="0" value="{{ old('partner_assets', 0) }}"></label>
                    <label>Woont u in Nederland?<select name="lives_in_netherlands"><option value="1">Ja</option><option value="0" @selected(old('lives_in_netherlands') === '0')>Nee</option></select></label>
                    @if(in_array($selectedSlug, ['zorgtoeslag', 'huurtoeslag'], true))<label>Uw leeftijd op 1 januari 2026<input type="number" name="age" min="0" max="120" required value="{{ old('age') }}"></label>@endif
                    @if($selectedSlug === 'zorgtoeslag')<label>Heeft u een Nederlandse zorgverzekering?<select name="has_health_insurance"><option value="1">Ja</option><option value="0" @selected(old('has_health_insurance') === '0')>Nee</option></select></label>@endif
                    @if($selectedSlug === 'huurtoeslag')
                        <label>Kale huur per maand<input type="number" name="rent" min="0" step="0.01" required value="{{ old('rent') }}"></label><label>Aantal personen in huishouden<input type="number" name="household_size" min="1" max="20" required value="{{ old('household_size', 1) }}"></label><label>Zelfstandige woonruimte?<select name="independent_home"><option value="1">Ja</option><option value="0" @selected(old('independent_home') === '0')>Nee</option></select></label><label>Geldige huurovereenkomst?<select name="rental_agreement"><option value="1">Ja</option><option value="0" @selected(old('rental_agreement') === '0')>Nee</option></select></label><label>Heeft u een kind?<select name="has_child"><option value="0">Nee</option><option value="1" @selected(old('has_child') === '1')>Ja</option></select></label>
                    @endif
                    @if($selectedSlug === 'kinderopvangtoeslag')
                        <label>Aantal kinderen in opvang<input type="number" name="children" min="1" max="20" required value="{{ old('children', 1) }}"></label><label>Soort opvang<select name="childcare_type"><option value="dagopvang">Dagopvang</option><option value="bso">Buitenschoolse opvang</option><option value="gastouder">Gastouderopvang</option></select></label><label>Opvanguren per maand<input type="number" name="childcare_hours" min="0" max="230" step="0.5" required value="{{ old('childcare_hours') }}"></label><label>Uurtarief opvang<input type="number" name="childcare_hourly_rate" min="0" step="0.01" required value="{{ old('childcare_hourly_rate') }}"></label><label>Geregistreerde opvang?<select name="registered_childcare"><option value="1">Ja</option><option value="0">Nee</option></select></label><label>Werkt/studeert u of volgt u een traject?<select name="applicant_activity"><option value="1">Ja</option><option value="0">Nee</option></select></label><label>Werkt/studeert uw partner ook?<select name="partner_activity"><option value="1">Ja</option><option value="0">Nee / geen partner</option></select></label>
                    @endif
                    @if($selectedSlug === 'kindgebonden-budget')
                        <label>Aantal kinderen jonger dan 18<input type="number" name="children" min="1" max="20" required value="{{ old('children', 1) }}"></label><label>Kinderen van 12 t/m 15 jaar<input type="number" name="children_12_15" min="0" max="20" required value="{{ old('children_12_15', 0) }}"></label><label>Kinderen van 16 of 17 jaar<input type="number" name="children_16_17" min="0" max="20" required value="{{ old('children_16_17', 0) }}"></label><label>Ontvangt u kinderbijslag?<select name="child_benefit"><option value="1">Ja</option><option value="0">Nee</option></select></label>
                    @endif
                    <button class="button button-primary" type="submit">Bereken mijn indicatie</button>
                </form>
            </div>
        @else
            <div class="section-heading"><h2>Kies een toeslag</h2></div><div class="card-grid">@foreach($allowances as $slug => $item)<article class="card"><span class="tag">{{ $item['category'] }}</span><h3>{{ $item['name'] }}</h3><p>{{ $item['intro'] }}</p><a class="text-link" href="{{ route('proefberekening', ['toeslag' => $slug]) }}">Start berekening →</a></article>@endforeach</div>
        @endif
    </div></section>
</x-layout>
