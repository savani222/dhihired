<?php

namespace Tests\Feature;

use App\Models\Article;
use Database\Seeders\BlogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DhiHiredBlogTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(BlogSeeder::class);
    }

    public function test_homepage_renders_seeded_articles_and_categories(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('DhiHired');
        $response->assertSee('Hiring Playbooks');
        $response->assertSee('How to Design a Structured Interview Loop');
        $response->assertSee('images/covers/hiring-playbooks.svg', false);
        $response->assertSee('class="pagination"', false);
    }

    public function test_search_filters_articles(): void
    {
        $response = $this->get('/?q=STAR+Method');

        $response->assertStatus(200);
        $response->assertSee('Mastering the STAR Method');
    }

    public function test_category_and_article_pages_render(): void
    {
        $this->get('/category/interview-prep')
            ->assertStatus(200)
            ->assertSee('Interview Prep');

        $article = Article::firstOrFail();

        $this->get('/articles/' . $article->slug)
            ->assertStatus(200)
            ->assertSee($article->title)
            ->assertSee('application/ld+json', false);
    }

    public function test_all_adsense_compliance_pages_render(): void
    {
        foreach ([
            '/about',
            '/contact',
            '/privacy-policy',
            '/terms-of-service',
            '/editorial-policy',
            '/disclaimer',
        ] as $path) {
            $this->get($path)->assertStatus(200);
        }
    }

    public function test_contact_form_stores_message(): void
    {
        $response = $this->post('/contact', [
            'name' => 'Maulik Savani',
            'email' => 'maulik@example.com',
            'subject' => 'Editorial Feedback',
            'message' => 'Great structured interview guide, would love more examples.',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('contact_messages', [
            'email' => 'maulik@example.com',
            'subject' => 'Editorial Feedback',
        ]);
    }

    public function test_newsletter_subscription_stores_subscriber(): void
    {
        $response = $this->post('/subscribe', [
            'email' => 'hiring@example.com',
            'interest' => 'employer',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('subscribers', [
            'email' => 'hiring@example.com',
            'interest' => 'employer',
        ]);
    }

    public function test_seo_endpoints_return_valid_responses(): void
    {
        $this->get('/sitemap.xml')
            ->assertStatus(200)
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee('<urlset', false);

        $this->get('/ads.txt')
            ->assertStatus(200)
            ->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
            ->assertSee('pub-7631051981435142');

        $this->get('/robots.txt')
            ->assertStatus(200)
            ->assertSee('Sitemap:');
    }
}
