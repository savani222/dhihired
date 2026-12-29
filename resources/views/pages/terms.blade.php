@extends('layouts.app')

@section('title', 'Terms of Service — DhiHired')
@section('meta_description', 'Terms and conditions for using DhiHired (dhihired.com).')

@section('content')
<div class="container">
    <div class="page-card prose">
        <h1>Terms of Service</h1>
        <div class="page-updated">Last Updated: {{ date('F j, Y') }}</div>

        <p>
            By accessing <strong>DhiHired</strong> (<code>https://dhihired.com</code>), you agree to be bound by these Terms of Service and all applicable laws and regulations. If you do not agree with any of these terms, please discontinue use of this website.
        </p>

        <h2>1. Intellectual Property &amp; Permitted Use</h2>
        <p>
            All original articles, playbooks, graphics, and site code published on DhiHired are protected by copyright and intellectual property laws. You may read, share links to, and quote brief excerpts of our articles with clear attribution and a link back to <code>https://dhihired.com</code>. Republishing full articles or scraping content for automated redistribution is prohibited without written permission.
        </p>

        <h2>2. User Conduct</h2>
        <p>When using our contact or subscription forms, you agree not to submit unlawful, abusive, deceptive, or automated spam content, or attempt to disrupt the availability or security of the website.</p>

        <h2>3. External Links &amp; Third-Party Ads</h2>
        <p>
            DhiHired may contain links to third-party websites and display third-party advertisements (such as Google AdSense). We do not endorse or assume responsibility for the content, privacy practices, or services of external sites.
        </p>

        <h2>4. Limitation of Liability</h2>
        <p>
            DhiHired provides its content on an &ldquo;as-is&rdquo; basis without warranties of any kind. In no event shall DhiHired or its contributors be liable for any direct, indirect, or consequential damages arising from your use of the information on this site.
        </p>

        <h2>5. Changes to Terms</h2>
        <p>
            We may update these Terms of Service periodically as DhiHired evolves from an editorial publication into a hiring platform. Continued use of the site after changes are posted constitutes acceptance of the updated terms.
        </p>
    </div>
</div>
@endsection
