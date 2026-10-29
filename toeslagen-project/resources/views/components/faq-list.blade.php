@props(['items'])
<div class="faq-list">@foreach($items as $question => $answer)<details><summary>{{ $question }}</summary><p>{{ $answer }}</p></details>@endforeach</div>
