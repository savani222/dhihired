@extends('layouts.app')

@section('title', config('dhihired.name') . ' — Practical Hiring Insights & Career Strategy')
@section('meta_description', config('dhihired.description'))

@section('content')
<section class="hero">
    <div class="container">
        <span class="hero-badge">Hiring &amp; Career Research</span>
        <h1>Evidence-Based Hiring Playbooks &amp; Career Strategy</h1>
        <p>
            DhiHired publishes practical guides on structured interviewing, resume positioning, remote onboarding, and compensation transparency—built for hiring teams and ambitious professionals.
        </p>

        <div class="category-bar">
            <a href="{{ route('home') }}" class="cat-pill {{ $search === '' ? 'active' : '' }}">All Guides</a>
            @foreach($categories as $category)
                <a href="{{ route('blog.category', $category->slug) }}" class="cat-pill">
                    {{ $category->name }} ({{ $category->articles_count }})
                </a>
            @endforeach
        </div>
    </div>
</section>

<div class="container">
    <x-ad-slot slotKey="top" />

    @if(session('newsletter_success'))
        <div class="alert alert-success" style="margin-top: 24px;">
            {{ session('newsletter_success') }}
        </div>
    @endif

    @if($errors->has('email'))
        <div class="alert alert-error" style="margin-top: 24px;">
            {{ $errors->first('email') }}
        </div>
    @endif

    @if($search !== '')
        <section class="section">
            <div class="section-header">
                <h2 class="section-title">Search results for &ldquo;{{ $search }}&rdquo; ({{ $articles->total() }})</h2>
                <a href="{{ route('home') }}">Clear search</a>
            </div>

            @if($articles->isEmpty())
                <div class="card">
                    <p style="margin: 0;">No articles matched your query. Try another keyword or browse a category above.</p>
                </div>
            @else
                <div class="grid-3">
                    @foreach($articles as $article)
                        <x-article-card :article="$article" />
                    @endforeach
                </div>
            @endif
        </section>
    @else
        @if($featuredArticles->isNotEmpty())
            <section class="section">
                <div class="section-header">
                    <h2 class="section-title">Featured Guides</h2>
                </div>
                <div class="grid-3">
                    @foreach($featuredArticles as $article)
                        <x-article-card :article="$article" />
                    @endforeach
                </div>
            </section>
        @endif

        <section class="section">
            <div class="section-header">
                <h2 class="section-title">Latest Articles</h2>
            </div>
            <div class="grid-3">
                @foreach($articles as $article)
                    <x-article-card :article="$article" />
                @endforeach
            </div>

            @if($articles->hasPages())
                <div class="pagination-wrap">
                    {{ $articles->links('components.pagination') }}
                </div>
            @endif
        </section>
    @endif

    <section class="newsletter-box" aria-label="Newsletter and Phase 2 Early Access">
        <div>
            <h2>Get Weekly Hiring Insights &amp; Early Platform Access</h2>
            <p>
                Receive our latest hiring playbooks and interview frameworks, plus priority access when DhiHired opens its curated hiring platform in Phase 2.
            </p>
        </div>
        <form action="{{ route('blog.subscribe') }}" method="POST" class="newsletter-form">
            @csrf
            <input type="email" name="email" placeholder="you@company.com" required aria-label="Email address">
            <select name="interest" aria-label="Your primary interest">
                <option value="both">Hiring &amp; Career</option>
                <option value="employer">I'm Hiring Talent</option>
                <option value="job_seeker">I'm Exploring Roles</option>
            </select>
            <button type="submit" class="btn btn-primary">Subscribe</button>
        </form>
    </section>
</div>
@endsection
