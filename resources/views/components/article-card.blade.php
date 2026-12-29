@props(['article'])

@php
    $svgRel = 'images/covers/' . $article->category->slug . '.svg';
    $pngRel = 'images/covers/' . $article->category->slug . '.png';
    $coverRel = file_exists(public_path($svgRel)) ? $svgRel : (file_exists(public_path($pngRel)) ? $pngRel : null);
@endphp

<article class="card">
    @if($coverRel)
        <a href="{{ route('blog.show', $article->slug) }}" class="card-cover-link" aria-hidden="true" tabindex="-1">
            <img src="{{ asset($coverRel) }}"
                 alt="{{ $article->title }}"
                 class="card-cover"
                 loading="lazy">
        </a>
    @endif

    <div class="card-body">
        <div>
            <a href="{{ route('blog.category', $article->category->slug) }}" class="card-badge" style="color: {{ $article->category->accent_color }};">
                {{ $article->category->name }}
            </a>
            <h3 class="card-title">
                <a href="{{ route('blog.show', $article->slug) }}">{{ $article->title }}</a>
            </h3>
            <p class="card-excerpt">{{ $article->excerpt }}</p>
        </div>

        <div class="card-meta">
            <span>By {{ $article->author->name }}</span>
            <span>{{ $article->published_at->format('M j, Y') }} &middot; {{ $article->reading_time_minutes }} min read</span>
        </div>
    </div>
</article>
