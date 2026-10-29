<x-layout title="Wachtwoord wijzigen">
    <x-page-heading title="Wachtwoord wijzigen" intro="Kies een nieuw wachtwoord voor uw ToeslagWijzer-account." label="Beveiliging" />
    <section class="section"><div class="container narrow form-card">
        @if(session('success'))<div class="flash flash-success">{{ session('success') }}</div>@endif
        @if($errors->any())<div class="flash flash-error"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        <form class="form-grid" method="POST" action="{{ route('wachtwoord.update') }}">
            @csrf @method('PUT')
            <label>Huidig wachtwoord<input type="password" name="current_password" autocomplete="current-password" required></label>
            <label>Nieuw wachtwoord<input type="password" name="password" autocomplete="new-password" required></label>
            <label>Nieuw wachtwoord bevestigen<input type="password" name="password_confirmation" autocomplete="new-password" required></label>
            <button class="button button-primary" type="submit">Wachtwoord wijzigen</button>
        </form>
    </div></section>
</x-layout>
