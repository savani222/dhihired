<?php

return [
    'name' => env('APP_NAME', 'DhiHired'),
    'domain' => 'dhihired.com',
    'url' => env('APP_URL', 'https://dhihired.com'),
    'tagline' => 'Practical Hiring Insights, Career Strategy & Talent Intelligence',
    'description' => 'DhiHired publishes research-backed hiring guides, interview frameworks, resume strategies, and workforce insights for employers and job seekers.',
    'contact_email' => 'contact@dhihired.com',
    'editorial_email' => 'editorial@dhihired.com',
    'privacy_email' => 'privacy@dhihired.com',
    'adsense' => [
        // Format: ca-pub-XXXXXXXXXXXXXXXX
        'publisher_id' => env('ADSENSE_PUBLISHER_ID', 'ca-pub-7631051981435142'),
        'slots' => [
            'top' => env('ADSENSE_SLOT_TOP', ''),
            'in_article' => env('ADSENSE_SLOT_IN_ARTICLE', ''),
            'sidebar' => env('ADSENSE_SLOT_SIDEBAR', ''),
        ],
    ],
];
