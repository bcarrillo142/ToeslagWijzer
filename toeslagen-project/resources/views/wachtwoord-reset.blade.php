<x-layout title="Wachtwoord opnieuw instellen">
    <x-page-heading title="Nieuw wachtwoord kiezen" intro="Kies een nieuw wachtwoord voor uw ToeslagWijzer-account." label="Beveiliging" />
    <section class="section"><div class="container narrow form-card">
        @if($errors->any())<div class="flash flash-error"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        <form class="form-grid" method="POST" action="{{ route('password.update') }}">@csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <label>E-mailadres<input type="email" name="email" value="{{ old('email', $email) }}" autocomplete="email" required></label>
            <label>Nieuw wachtwoord<input type="password" name="password" autocomplete="new-password" required></label>
            <label>Wachtwoord bevestigen<input type="password" name="password_confirmation" autocomplete="new-password" required></label>
            <button class="button button-primary" type="submit">Wachtwoord opslaan</button>
        </form>
    </div></section>
</x-layout>
