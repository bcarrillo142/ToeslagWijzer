@props(['title', 'intro' => '', 'label' => 'ToeslagWijzer'])
<div class="page-heading"><div class="container"><p class="eyebrow">{{ $label }}</p><h1>{{ $title }}</h1>@if($intro)<p class="lead">{{ $intro }}</p>@endif</div></div>
