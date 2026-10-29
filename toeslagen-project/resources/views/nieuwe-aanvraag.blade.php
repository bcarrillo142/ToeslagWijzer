<x-layout title="Nieuwe aanvraag">
    <x-page-heading title="Nieuwe interne aanvraag" intro="Bereid uw aanvraag voor binnen de veilige oefenomgeving van ToeslagWijzer." label="Aanvragen" />
    <section class="section"><div class="container narrow">
        <x-notice title="Dit is geen aanvraag bij de overheid"><p>Een aanvraag in dit schoolproject wordt niet naar Dienst Toeslagen of de Belastingdienst gestuurd.</p></x-notice>
        @if($errors->any())<div class="flash flash-error"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        <div class="card form-card"><div class="step-label">Stap 1 · Aanvraaggegevens</div><h2>Wat wilt u voorbereiden?</h2>
            <form class="form-grid" method="POST" action="{{ route('aanvragen.store') }}">
                @csrf
                <label>Toeslag<select name="allowance_slug" required><option value="">Kies een toeslag</option>@foreach($allowances as $slug => $item)<option value="{{ $slug }}" @selected(request('toeslag') === $slug || old('allowance_slug') === $slug)>{{ $item['name'] }}</option>@endforeach</select></label>
                <label>Voorkeur voor contact<input type="email" value="{{ auth()->user()->email }}" disabled><input type="hidden" name="contact_preference" value="email"><span class="small">We gebruiken uw account-e-mailadres.</span></label>
                <label>Opmerking (optioneel)<textarea name="notes" rows="4" maxlength="2000" placeholder="Welke informatie wilt u voorbereiden?">{{ old('notes') }}</textarea></label>
                <button class="button button-primary" type="submit">Aanvraag opslaan</button>
            </form>
        </div>
    </div></section>
</x-layout>
