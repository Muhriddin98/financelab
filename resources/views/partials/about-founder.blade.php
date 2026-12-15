<section class="ab-sec ab-founder">
    <div class="container ab-founder-grid">
        <div class="ab-founder-photo">
            @if($aboutFounder && $aboutFounder->photo_url)
            <img src="{{ $aboutFounder->photo_url }}?v={{ @filemtime(public_path(ltrim($aboutFounder->photo, '/'))) ?: 1 }}" alt="{{ $aboutFounder->name }}">
            @elseif(is_file(public_path('images/founder.webp')))
            <img src="/images/founder.webp?v={{ @filemtime(public_path('images/founder.webp')) ?: 1 }}" alt="{{ $aboutFounder->name ?? $founder['name'] }}">
            @else
            @include('partials.reference-image', ['name' => 'founder', 'alt' => $aboutFounder->name ?? $founder['name']])
            @endif
        </div>
        <div class="ab-founder-bio">
            <p class="ab-founder-eyebrow">{{ __('ui.about_founder_eyebrow') }}</p>
            <h2>{{ $aboutFounder->name ?? $founder['name'] }}</h2>
            <p>{{ $aboutFounder->description ?? (is_array($founder['bio']) ? implode(' ', $founder['bio']) : $founder['bio']) }}</p>
        </div>
        <div class="ab-founder-stats">
            @foreach($aboutPage['founder']['highlights'] as $h)
            <div class="ab-stat">
                <span class="ab-stat-icon">@include('partials.lucide', ['name' => $h['icon'], 'size' => 24])</span>
                <div class="ab-stat-body"><strong>{{ $h['title'] }}</strong><span>{{ $h['text'] }}</span></div>
            </div>
            @endforeach
        </div>
    </div>
</section>
