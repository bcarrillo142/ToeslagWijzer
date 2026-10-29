<a href="{{ route('toeslagenoverzicht') }}" @if(request()->routeIs('toeslagenoverzicht', 'toeslagen.show')) aria-current="page" @endif>Toeslagen</a>
<a href="{{ route('proefberekening') }}" @if(request()->routeIs('proefberekening')) aria-current="page" @endif>Proefberekening</a>
<a href="{{ route('faq') }}" @if(request()->routeIs('faq')) aria-current="page" @endif>Veelgestelde vragen</a>
@auth
    <a href="{{ route('dashboard') }}" @if(request()->routeIs('dashboard')) aria-current="page" @endif>Mijn overzicht</a>
    <form method="POST" action="{{ route('logout') }}" class="nav-logout">@csrf<button type="submit">Uitloggen</button></form>
@else
    <a href="{{ route('login') }}" @if(request()->routeIs('login')) aria-current="page" @endif>Inloggen</a>
    <a class="button button-small" href="{{ route('registreren') }}">Registreren</a>
@endauth
