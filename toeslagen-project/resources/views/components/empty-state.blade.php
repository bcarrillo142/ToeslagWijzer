@props(['title'])
<div class="empty-state"><span class="empty-symbol" aria-hidden="true">○</span><h3>{{ $title }}</h3><p>{{ $slot }}</p></div>
