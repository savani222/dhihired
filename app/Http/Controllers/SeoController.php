<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    public function sitemap(): Response
    {
        $articles = Article::published()->orderByDesc('published_at')->get();
        $categories = Category::orderBy('slug')->get();

        $staticUrls = [
            ['loc' => route('home'), 'priority' => '1.0', 'changefreq' => 'daily'],
            ['loc' => route('pages.about'), 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['loc' => route('pages.contact'), 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['loc' => route('pages.editorial'), 'priority' => '0.6', 'changefreq' => 'monthly'],
            ['loc' => route('pages.privacy'), 'priority' => '0.5', 'changefreq' => 'yearly'],
            ['loc' => route('pages.terms'), 'priority' => '0.5', 'changefreq' => 'yearly'],
            ['loc' => route('pages.disclaimer'), 'priority' => '0.5', 'changefreq' => 'yearly'],
        ];

        $content = view('seo.sitemap', compact('articles', 'categories', 'staticUrls'))->render();

        return response($content, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }

    public function adsTxt(): Response
    {
        $publisherId = trim((string) config('dhihired.adsense.publisher_id'));

        if ($publisherId !== '') {
            $pubId = str_starts_with($publisherId, 'ca-')
                ? substr($publisherId, 3)
                : $publisherId;

            $body = "google.com, {$pubId}, DIRECT, f08c47fec0942fa0\n";
        } else {
            $body = "# Configure ADSENSE_PUBLISHER_ID in .env (e.g. ca-pub-XXXXXXXXXXXXXXXX) to publish your ads.txt record.\n";
        }

        return response($body, 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
        ]);
    }

    public function robotsTxt(): Response
    {
        $sitemapUrl = url('/sitemap.xml');

        $body = "User-agent: *\nAllow: /\n\nSitemap: {$sitemapUrl}\n";

        return response($body, 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
        ]);
    }
}
