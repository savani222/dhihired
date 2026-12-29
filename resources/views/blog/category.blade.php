@extends('layouts.app')

@section('title', $category->name . ' — DhiHired')
@section('meta_description', $category->description)

@section('content')
<section class="hero">
    <div class="container">
        <div class="breadcrumbs">
            <a href="{{ route('home') }}">Home</a> &rsaquo; <span>{{ $category->name }}</span>
        </div>
        <h1>{{ $category->name }}</h1>
        <p>{{ $category->description }}</p>

        <div class="category-bar">
            <a href="{{ route('home') }}" class="cat-pill">All Guides</a>
            @foreach($categories as $cat)
                <a href="{{ route('blog.category', $cat->slug) }}" class="cat-pill {{ $cat->id === $category->id ? 'active' : '' }}">
                    {{ $cat->name }} ({{ $cat->articles_count }})
                </a>
            @endforeach
        </div>
    </div>
</section>

<div class="container">
    <x-ad-slot slotKey="top" />

    <section class="section">
        @if($articles->isEmpty())
            <div class="card">
                <p style="margin: 0;">No published articles in this category yet. Check back soon!</p>
            </div>
        @else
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
        @endif
    </section>
</div>
@endsection
