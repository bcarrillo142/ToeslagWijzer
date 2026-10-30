<x-layout title="Wachtwoord vergeten">
    <x-page-heading title="Wachtwoord vergeten" intro="Vraag een veilige link aan om uw wachtwoord opnieuw in te stellen." label="Beveiliging" />
    <section class="section"><div class="container narrow form-card">
        @if(session('success'))<div class="flash flash-success">{{ session('success') }}</div>@endif
        @if($errors->any())<div class="flash flash-error"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        <form class="form-grid" method="POST" action="{{ route('password.email') }}">@csrf
            <label>E-mailadres<input type="email" name="email" value="{{ old('email') }}" autocomplete="email" required></label>
            <button class="button button-primary" type="submit">Resetlink aanvragen</button>
        </form>
        <p class="form-footnote"><a class="text-link" href="{{ route('login') }}">Terug naar inloggen</a></p>
    </div></section>
</x-layout>
