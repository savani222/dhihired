@extends('layouts.app')

@section('title', $article->meta_title ?: ($article->title . ' — DhiHired'))
@section('meta_description', $article->meta_description ?: $article->excerpt)
@section('og_type', 'article')

@push('head')
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Article',
    'headline' => $article->title,
    'description' => $article->excerpt,
    'datePublished' => $article->published_at->toIso8601String(),
    'dateModified' => $article->updated_at->toIso8601String(),
    'author' => [
        '@type' => 'Person',
        'name' => $article->author->name,
    ],
    'publisher' => [
        '@type' => 'Organization',
        'name' => config('dhihired.name'),
        'url' => config('dhihired.url'),
    ],
    'mainEntityOfPage' => [
        '@type' => 'WebPage',
        '@id' => route('blog.show', $article->slug),
    ],
], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
@endpush

@section('content')
<div class="container">
    <div class="article-layout">
        <article class="article-main">
            <div class="breadcrumbs">
                <a href="{{ route('home') }}">Home</a> &rsaquo;
                <a href="{{ route('blog.category', $article->category->slug) }}">{{ $article->category->name }}</a> &rsaquo;
                <span>Article</span>
            </div>

            <header class="article-header">
                <a href="{{ route('blog.category', $article->category->slug) }}" class="card-badge" style="color: {{ $article->category->accent_color }};">
                    {{ $article->category->name }}
                </a>
                <h1>{{ $article->title }}</h1>
                <p class="article-lead">{{ $article->excerpt }}</p>

                <div class="article-meta-bar">
                    <span class="avatar-circle">{{ $article->author->initials }}</span>
                    <div>
                        <strong style="color: var(--text);">{{ $article->author->name }}</strong>
                        <span style="color: var(--text-light);"> &middot; {{ $article->author->role }}</span><br>
                        <span>Published {{ $article->published_at->format('F j, Y') }} &middot; {{ $article->reading_time_minutes }} min read</span>
                    </div>
                </div>
            </header>

            <x-ad-slot slotKey="in_article" />

            @php
                $svgRel = 'images/covers/' . $article->category->slug . '.svg';
                $pngRel = 'images/covers/' . $article->category->slug . '.png';
                $coverRel = file_exists(public_path($svgRel)) ? $svgRel : (file_exists(public_path($pngRel)) ? $pngRel : null);
            @endphp
            @if($coverRel)
                <img src="{{ asset($coverRel) }}"
                     alt="{{ $article->title }}"
                     class="article-cover">
            @endif

            <div class="prose">
                {!! $article->content !!}
            </div>

            <div class="author-box">
                <span class="avatar-circle" style="width: 48px; height: 48px; font-size: 0.95rem;">{{ $article->author->initials }}</span>
                <div>
                    <strong style="font-size: 1rem;">About {{ $article->author->name }}</strong>
                    <div style="font-size: 0.85rem; color: var(--primary-dark); font-weight: 600; margin-bottom: 6px;">{{ $article->author->role }}</div>
                    <p style="margin: 0; font-size: 0.92rem; color: var(--text-muted);">{{ $article->author->bio }}</p>
                </div>
            </div>
        </article>

        <aside aria-label="Sidebar">
            <x-ad-slot slotKey="sidebar" />

            <div class="sidebar-card">
                <h3>Topics</h3>
                <ul class="sidebar-list">
                    @foreach($categories as $cat)
                        <li>
                            <a href="{{ route('blog.category', $cat->slug) }}">
                                <span>{{ $cat->name }}</span>
                                <span>{{ $cat->articles_count }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            @if($relatedArticles->isNotEmpty())
                <div class="sidebar-card">
                    <h3>Related Guides</h3>
                    <ul class="sidebar-list">
                        @foreach($relatedArticles as $related)
                            <li>
                                <a href="{{ route('blog.show', $related->slug) }}" style="display: block;">
                                    <span style="color: var(--text); font-weight: 600; display: block; margin-bottom: 4px;">{{ $related->title }}</span>
                                    <span style="font-size: 0.8rem; color: var(--text-light);">{{ $related->reading_time_minutes }} min read</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="sidebar-card">
                <h3>Editorial Standards</h3>
                <p style="font-size: 0.88rem; color: var(--text-muted); margin: 0 0 10px;">
                    Every DhiHired guide is written and reviewed for practical accuracy, clarity, and fairness.
                </p>
                <a href="{{ route('pages.editorial') }}" style="font-size: 0.88rem; font-weight: 600;">Read our Editorial Policy &rarr;</a>
            </div>
        </aside>
    </div>
</div>
@endsection
