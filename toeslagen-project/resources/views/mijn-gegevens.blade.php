<x-layout title="Mijn gegevens">
    <x-page-heading title="Mijn gegevens" intro="Bekijk en wijzig de gegevens voor uw eigen ToeslagWijzer-overzicht." label="Profielbeheer" />
    <section class="section"><div class="container form-card">
        @if(session('success'))<div class="flash flash-success">{{ session('success') }}</div>@endif
        @if($errors->any())<div class="flash flash-error"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        <form class="form-grid two-columns" method="POST" action="{{ route('mijn-gegevens.update') }}">
            @csrf @method('PUT')
            <label>Naam<input type="text" name="name" value="{{ old('name', $user->name) }}" required></label>
            <label>E-mailadres<input type="email" name="email" value="{{ old('email', $user->email) }}" required></label>
            <label>Adres<input type="text" name="address" value="{{ old('address', $user->address) }}"></label>
            <label>Woonplaats<input type="text" name="city" value="{{ old('city', $user->city) }}"></label>
            <label>Inkomen per jaar<input type="number" name="annual_income" min="0" value="{{ old('annual_income', $user->annual_income) }}"></label>
            <label>Aantal gezinsleden<input type="number" name="household_size" min="0" max="20" value="{{ old('household_size', $user->household_size) }}"></label>
            <button class="button button-primary" type="submit">Gegevens opslaan</button>
        </form>
        <p class="form-footnote"><a class="text-link" href="{{ route('wachtwoord.edit') }}">Wachtwoord wijzigen →</a></p>
    </div></section>
</x-layout>
