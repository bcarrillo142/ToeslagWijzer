<x-layout title="Registreren">
    <x-page-heading title="Maak uw eigen overzicht" intro="Bewaar straks uw gegevens, proefberekeningen en interne aanvragen in één account." label="Registreren" />
    <section class="section"><div class="container narrow form-card">
        <x-notice title="Geen DigiD nodig"><p>Maak een eigen account aan. Gebruik voor deze schoolomgeving bij voorkeur fictieve testgegevens.</p></x-notice>
        @if($errors->any())<div class="flash flash-error"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        <form class="form-grid" method="POST" action="{{ route('registreren.store') }}">
            @csrf
            <label>Naam<input type="text" name="name" value="{{ old('name') }}" placeholder="Uw naam" autocomplete="name" required></label>
            <label>E-mailadres<input type="email" name="email" value="{{ old('email') }}" placeholder="naam@voorbeeld.nl" autocomplete="email" required></label>
            <label>Wachtwoord<input type="password" name="password" placeholder="Minimaal 8 tekens" autocomplete="new-password" required></label>
            <label>Wachtwoord bevestigen<input type="password" name="password_confirmation" placeholder="Herhaal uw wachtwoord" autocomplete="new-password" required></label>
            <button class="button button-primary" type="submit">Account aanmaken</button>
        </form>
        <p class="form-footnote">Heeft u al een account? <a class="text-link" href="{{ route('login') }}">Inloggen</a></p>
    </div></section>
</x-layout>
