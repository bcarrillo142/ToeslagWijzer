@props(['title' => 'Goed om te weten'])
<aside {{ $attributes->class(['notice']) }}><strong>{{ $title }}</strong><div>{{ $slot }}</div></aside>
