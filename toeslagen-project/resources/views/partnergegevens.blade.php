<x-layout title="Partnergegevens">
    <x-page-heading title="Partnergegevens" intro="Leg vast met wie u uw huishouden deelt voor uw eigen voorbereiding." label="Huishouden" />
    <section class="section"><div class="container narrow">
        <x-notice title="Belangrijk onderscheid"><p>Een partner in ToeslagWijzer is niet automatisch een officiële toeslagpartner. Dienst Toeslagen bepaalt dat volgens de wettelijke regels.</p></x-notice>
        @if(session('success'))<div class="flash flash-success">{{ session('success') }}</div>@endif
        @if($errors->any())<div class="flash flash-error"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        <div class="card form-card"><h2>{{ $partner ? 'Partnergegevens wijzigen' : 'Partner toevoegen' }}</h2>
            <form class="form-grid" method="POST" action="{{ route('partnergegevens.update') }}">
                @csrf @method('PUT')
                <label>Naam<input type="text" name="name" value="{{ old('name', $partner?->name) }}" required></label>
                <label>E-mailadres<input type="email" name="email" value="{{ old('email', $partner?->email) }}"></label>
                <label>Inkomen per jaar<input type="number" name="annual_income" min="0" value="{{ old('annual_income', $partner?->annual_income) }}"></label>
                <button class="button button-primary" type="submit">Partnergegevens opslaan</button>
            </form>
            @if($partner)<form method="POST" action="{{ route('partnergegevens.destroy') }}" class="danger-action">@csrf @method('DELETE')<button class="text-link danger-link" type="submit">Partnergegevens verwijderen</button></form>@endif
        </div>
    </div></section>
</x-layout>
