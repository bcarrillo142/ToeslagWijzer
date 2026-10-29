@props(['href', 'variant' => 'primary'])
<a {{ $attributes->class(['button', 'button-'.$variant]) }} href="{{ $href }}">{{ $slot }}</a>
