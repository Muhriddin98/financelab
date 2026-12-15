<article class="ab-adv-card">
    <div class="ab-adv-photo">
        @if($m->photo_url)
        <img src="{{ $m->photo_url }}?v={{ @filemtime(public_path(ltrim($m->photo, '/'))) ?: 1 }}" alt="{{ $m->name }}">
        @else
        <span class="ab-adv-ph">@include('partials.lucide', ['name' => 'user', 'size' => 48])</span>
        @endif
    </div>
    <div class="ab-adv-body">
        <h3>{{ $m->name }}</h3>
        @if($m->role)<p class="ab-adv-role">{{ $m->role }}</p>@endif
        <span class="ab-adv-line"></span>
        <p class="ab-adv-text">{{ $m->description }}</p>
    </div>
</article>
