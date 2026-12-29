@extends('layouts.app')

@section('title', 'About Us — DhiHired')
@section('meta_description', 'Learn about DhiHired, our editorial mission in hiring and career strategy, and our roadmap toward a transparent hiring platform.')

@section('content')
<div class="container">
    <div class="page-card prose">
        <h1>About DhiHired</h1>
        <div class="page-updated">Domain: dhihired.com &middot; Independent Hiring &amp; Career Publication</div>

        <p>
            <strong>DhiHired</strong> is an independent publication dedicated to making hiring clearer, fairer, and more effective for both employers and job seekers.
        </p>

        <h2>Our Two-Phase Mission</h2>
        <ul>
            <li><strong>Phase 1 — Practical Hiring &amp; Career Intelligence:</strong> We publish research-backed playbooks on structured interviewing, unbiased candidate evaluation, resume positioning, remote onboarding, and transparent compensation.</li>
            <li><strong>Phase 2 — Curated Hiring Platform:</strong> As our readership and employer community grow, DhiHired plans to introduce a focused hiring platform built around structured scorecards, transparent pay bands, and respectful candidate communication.</li>
        </ul>

        <h2>Editorial Contributors</h2>
        <p>Our guides are authored by practitioners with hands-on experience in recruiting, people operations, and career coaching:</p>

        <div style="display: grid; gap: 16px; margin-top: 18px;">
            @foreach($authors as $author)
                <div class="author-box" style="margin-top: 0;">
                    <span class="avatar-circle" style="width: 44px; height: 44px;">{{ $author->initials }}</span>
                    <div>
                        <strong>{{ $author->name }}</strong>
                        <div style="font-size: 0.85rem; color: var(--primary-dark); font-weight: 600;">{{ $author->role }}</div>
                        <p style="margin: 6px 0 0; font-size: 0.92rem; color: var(--text-muted);">{{ $author->bio }}</p>
                    </div>
                </div>
            @endforeach
        </div>

        <h2 style="margin-top: 28px;">Get in Touch</h2>
        <p>
            Have a question, correction, or partnership inquiry? Visit our <a href="{{ route('pages.contact') }}">Contact page</a> or email us directly at <a href="mailto:{{ config('dhihired.contact_email') }}">{{ config('dhihired.contact_email') }}</a>.
        </p>
    </div>
</div>
@endsection
