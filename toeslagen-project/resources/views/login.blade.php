<x-layout title="Inloggen">
    <x-page-heading title="Welkom terug" intro="Log in bij uw eigen ToeslagWijzer-account." label="Eigen account" />
    <section class="section"><div class="container narrow form-card">
        <x-notice title="Geen DigiD nodig"><p>ToeslagWijzer gebruikt een eigen account. Dit is geen officiële overheidsinlog.</p></x-notice>
        @if(session('success'))<div class="flash flash-success">{{ session('success') }}</div>@endif
        @if($errors->any())<div class="flash flash-error"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        <form class="form-grid" method="POST" action="{{ route('login.store') }}">
            @csrf
            <label>E-mailadres<input type="email" name="email" value="{{ old('email') }}" placeholder="naam@voorbeeld.nl" autocomplete="email" required></label>
            <label>Wachtwoord<input type="password" name="password" placeholder="Uw wachtwoord" autocomplete="current-password" required></label>
            <label class="choice"><input type="checkbox" name="remember" value="1"> Ingelogd blijven op dit apparaat</label>
            <button class="button button-primary" type="submit">Inloggen</button>
        </form>
        <p class="form-footnote"><a class="text-link" href="{{ route('password.request') }}">Wachtwoord vergeten?</a></p>
        <p class="form-footnote">Nog geen account? <a class="text-link" href="{{ route('registreren') }}">Registreren</a></p>
    </div></section>
</x-layout>
