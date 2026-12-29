<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('dhihired.name') . ' — ' . config('dhihired.tagline'))</title>
    <meta name="description" content="@yield('meta_description', config('dhihired.description'))">
    <link rel="canonical" href="@yield('canonical', url()->current())">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/dhihired-icon.svg') }}">

    <!-- Open Graph -->
    <meta property="og:site_name" content="{{ config('dhihired.name') }}">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:title" content="@yield('title', config('dhihired.name'))">
    <meta property="og:description" content="@yield('meta_description', config('dhihired.description'))">
    <meta property="og:url" content="@yield('canonical', url()->current())">

    <!-- Fonts & Styles -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/dhihired.css') }}">

    @if(config('dhihired.adsense.publisher_id'))
        <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client={{ config('dhihired.adsense.publisher_id') }}" crossorigin="anonymous"></script>
    @endif

    @stack('head')
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
            <a href="{{ route('home') }}" class="brand" aria-label="DhiHired Home">
                <img src="{{ asset('images/dhihired-logo.svg') }}" alt="DhiHired" height="36" style="display: block; height: 36px; width: auto;">
            </a>

            <nav class="main-nav" aria-label="Main Navigation">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Guides</a>
                <a href="{{ route('blog.category', 'hiring-playbooks') }}" class="{{ request()->is('category/hiring-playbooks') ? 'active' : '' }}">Hiring</a>
                <a href="{{ route('blog.category', 'interview-prep') }}" class="{{ request()->is('category/interview-prep') ? 'active' : '' }}">Interviews</a>
                <a href="{{ route('blog.category', 'resume-career') }}" class="{{ request()->is('category/resume-career') ? 'active' : '' }}">Careers</a>
                <a href="{{ route('pages.about') }}" class="{{ request()->routeIs('pages.about') ? 'active' : '' }}">About</a>
                <a href="{{ route('pages.contact') }}" class="{{ request()->routeIs('pages.contact') ? 'active' : '' }}">Contact</a>
            </nav>

            <form action="{{ route('home') }}" method="GET" class="header-search" role="search">
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Search hiring guides..." aria-label="Search hiring guides">
                <button type="submit" class="btn btn-primary btn-sm">Search</button>
            </form>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container">
            <div class="footer-grid">
                <div>
                    <h4>DhiHired</h4>
                    <p style="font-size: 0.9rem; color: #94a3b8; margin: 0 0 10px;">
                        {{ config('dhihired.description') }}
                    </p>
                    <p style="font-size: 0.84rem; color: #64748b; margin: 0;">
                        Phase 1: Independent Hiring &amp; Career Editorial Hub.<br>
                        Phase 2: Upcoming Curated Hiring Platform.
                    </p>
                </div>

                <div>
                    <h4>Topics</h4>
                    <ul>
                        <li><a href="{{ route('blog.category', 'hiring-playbooks') }}">Hiring Playbooks</a></li>
                        <li><a href="{{ route('blog.category', 'interview-prep') }}">Interview Prep</a></li>
                        <li><a href="{{ route('blog.category', 'resume-career') }}">Resume &amp; Career</a></li>
                        <li><a href="{{ route('blog.category', 'remote-hybrid-work') }}">Remote &amp; Hybrid Work</a></li>
                        <li><a href="{{ route('blog.category', 'compensation-offers') }}">Compensation &amp; Offers</a></li>
                    </ul>
                </div>

                <div>
                    <h4>Company</h4>
                    <ul>
                        <li><a href="{{ route('pages.about') }}">About Us</a></li>
                        <li><a href="{{ route('pages.editorial') }}">Editorial Policy</a></li>
                        <li><a href="{{ route('pages.contact') }}">Contact Us</a></li>
                        <li><a href="{{ route('seo.sitemap') }}">XML Sitemap</a></li>
                    </ul>
                </div>

                <div>
                    <h4>Legal &amp; Compliance</h4>
                    <ul>
                        <li><a href="{{ route('pages.privacy') }}">Privacy Policy</a></li>
                        <li><a href="{{ route('pages.terms') }}">Terms of Service</a></li>
                        <li><a href="{{ route('pages.disclaimer') }}">Disclaimer</a></li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <span>&copy; {{ date('Y') }} DhiHired (dhihired.com). All rights reserved.</span>
                <span>Editorial inquiries: <a href="mailto:{{ config('dhihired.contact_email') }}">{{ config('dhihired.contact_email') }}</a></span>
            </div>
        </div>
    </footer>

    <div id="cookieBanner" class="cookie-banner" role="dialog" aria-live="polite" aria-label="Cookie consent">
        <div>
            DhiHired uses essential cookies and third-party advertising cookies (such as Google AdSense) to improve site experience and display relevant content. Read our <a href="{{ route('pages.privacy') }}" style="color: #5eead4; text-decoration: underline;">Privacy Policy</a>.
        </div>
        <button type="button" id="acceptCookiesBtn" class="btn btn-primary btn-sm" style="white-space: nowrap;">Accept &amp; Continue</button>
    </div>

    <script>
        (function () {
            var key = 'dhihired_cookie_consent';
            var banner = document.getElementById('cookieBanner');
            var btn = document.getElementById('acceptCookiesBtn');
            if (!localStorage.getItem(key) && banner) {
                banner.classList.add('show');
            }
            if (btn) {
                btn.addEventListener('click', function () {
                    localStorage.setItem(key, 'accepted');
                    banner.classList.remove('show');
                });
            }
        })();
    </script>
</body>
</html>
