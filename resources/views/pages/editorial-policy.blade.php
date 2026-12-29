@extends('layouts.app')

@section('title', 'Editorial Policy — DhiHired')
@section('meta_description', 'How DhiHired researches, writes, reviews, and updates hiring and career articles.')

@section('content')
<div class="container">
    <div class="page-card prose">
        <h1>Editorial &amp; Fact-Checking Policy</h1>
        <div class="page-updated">Transparency &amp; Quality Standards at DhiHired</div>

        <p>
            DhiHired is committed to publishing accurate, practical, and original content for hiring managers, recruiters, and job seekers. Because career and hiring decisions meaningfully impact people's livelihoods, we hold every article to clear editorial standards.
        </p>

        <h2>1. Originality &amp; Practitioner Focus</h2>
        <p>
            Every guide on DhiHired is written to solve real hiring or job-search problems with concrete frameworks, examples, and checklists. We do not publish spun, thin, or clickbait articles.
        </p>

        <h2>2. Independence From Advertising</h2>
        <p>
            Our editorial content is strictly separated from advertising. Display ads served through third-party networks (such as Google AdSense) are clearly labeled and never influence our editorial recommendations or rankings.
        </p>

        <h2>3. Corrections &amp; Updates</h2>
        <p>
            Hiring practices, labor standards, and compensation norms evolve. We periodically review existing guides to keep them accurate. If you spot a factual error or outdated recommendation, please email <a href="mailto:{{ config('dhihired.editorial_email') }}">{{ config('dhihired.editorial_email') }}</a> so our team can review and update the article promptly.
        </p>
    </div>
</div>
@endsection
