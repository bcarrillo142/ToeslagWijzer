@props(['slug', 'item'])
<article class="card allowance-card">
    <div class="card-top"><span class="icon" aria-hidden="true">{{ $item['icon'] }}</span><span class="tag">{{ $item['category'] }}</span></div>
    <h3>{{ $item['name'] }}</h3><p>{{ $item['intro'] }}</p>
    <a class="text-link" href="{{ route('toeslagen.show', $slug) }}">Meer over {{ strtolower($item['name']) }} <span aria-hidden="true">→</span></a>
</article>
