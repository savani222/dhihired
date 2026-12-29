@extends('layouts.app')

@section('title', 'Privacy Policy — DhiHired')
@section('meta_description', 'Privacy Policy for DhiHired (dhihired.com), including Google AdSense, DoubleClick cookies, analytics, and user data rights.')

@section('content')
<div class="container">
    <div class="page-card prose">
        <h1>Privacy Policy</h1>
        <div class="page-updated">Effective Date: {{ date('F j, Y') }} &middot; Website: https://dhihired.com</div>

        <p>
            At <strong>DhiHired</strong> (accessible from <code>https://dhihired.com</code>), one of our main priorities is the privacy of our visitors. This Privacy Policy document explains the types of information that are collected and recorded by DhiHired and how we use it.
        </p>

        <h2>1. Information We Collect</h2>
        <p>We only collect personal information that you voluntarily provide to us, including:</p>
        <ul>
            <li><strong>Contact Form Submissions:</strong> Your name, email address, subject, and message when you contact us via our Contact page.</li>
            <li><strong>Newsletter &amp; Early Access Subscriptions:</strong> Your email address and selected interest (hiring or job seeking) when you subscribe.</li>
            <li><strong>Log Files:</strong> Standard server log information such as IP addresses, browser type, Internet Service Provider (ISP), date/time stamp, and referring/exit pages used for security and aggregate traffic analysis.</li>
        </ul>

        <h2>2. Google AdSense &amp; Third-Party Advertising Cookies</h2>
        <p>
            DhiHired may use <strong>Google AdSense</strong> to display advertisements. Google is a third-party vendor that uses cookies (including the DoubleClick DART cookie) to serve ads to visitors based on their visit to <code>dhihired.com</code> and other websites on the internet.
        </p>
        <ul>
            <li>Third-party vendors, including Google, use cookies to serve ads based on a user's prior visits to this website or other websites.</li>
            <li>Google's use of advertising cookies enables it and its partners to serve ads to users based on their visit to our site and/or other sites on the Internet.</li>
            <li>Users may opt out of personalized advertising by visiting <a href="https://www.google.com/settings/ads" target="_blank" rel="noopener noreferrer">Google Ads Settings</a>.</li>
            <li>You may also opt out of third-party vendors' use of cookies for personalized advertising by visiting <a href="https://www.aboutads.info/choices/" target="_blank" rel="noopener noreferrer">www.aboutads.info</a>.</li>
        </ul>
        <p>
            DhiHired has no access to or control over cookies that are used by third-party advertisers. Please consult the respective privacy policies of these third-party ad servers for more detailed information on their practices and instructions about how to opt out.
        </p>

        <h2>3. How We Use Your Information</h2>
        <ul>
            <li>To operate, maintain, and improve our editorial website.</li>
            <li>To respond to inquiries submitted through our contact form.</li>
            <li>To send requested newsletter updates and Phase 2 platform launch announcements (you can unsubscribe at any time).</li>
            <li>To detect and prevent spam, abuse, or security incidents.</li>
        </ul>

        <h2>4. GDPR &amp; CCPA Privacy Rights</h2>
        <p>
            Depending on your jurisdiction (including the EEA, UK, or California), you have the right to request access to the personal data we hold about you, request correction or deletion of your data, or withdraw consent for marketing communications. To exercise any of these rights, please email <a href="mailto:{{ config('dhihired.privacy_email') }}">{{ config('dhihired.privacy_email') }}</a>.
        </p>

        <h2>5. Children's Information</h2>
        <p>
            DhiHired does not knowingly collect any Personal Identifiable Information from children under the age of 13. If you believe your child provided this kind of information on our website, please contact us immediately so we can promptly remove it.
        </p>

        <h2>6. Contact Us</h2>
        <p>
            If you have additional questions about this Privacy Policy, please contact us at <a href="mailto:{{ config('dhihired.privacy_email') }}">{{ config('dhihired.privacy_email') }}</a>.
        </p>
    </div>
</div>
@endsection
