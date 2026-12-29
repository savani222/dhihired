<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\Subscriber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $categories = Category::withCount(['articles' => fn ($q) => $q->published()])
            ->orderBy('name')
            ->get();

        $featuredArticles = collect();
        if ($search === '') {
            $featuredArticles = Article::with(['category', 'author'])
                ->published()
                ->where('is_featured', true)
                ->orderByDesc('published_at')
                ->take(3)
                ->get();
        }

        $articlesQuery = Article::with(['category', 'author'])
            ->published()
            ->orderByDesc('published_at');

        if ($search !== '') {
            $articlesQuery->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('excerpt', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%");
            });
        }

        $articles = $articlesQuery->paginate(9)->withQueryString();

        return view('blog.index', compact(
            'categories',
            'featuredArticles',
            'articles',
            'search'
        ));
    }

    public function category(string $slug): View
    {
        $category = Category::where('slug', $slug)->firstOrFail();

        $categories = Category::withCount(['articles' => fn ($q) => $q->published()])
            ->orderBy('name')
            ->get();

        $articles = Article::with(['category', 'author'])
            ->published()
            ->where('category_id', $category->id)
            ->orderByDesc('published_at')
            ->paginate(9);

        return view('blog.category', compact('category', 'categories', 'articles'));
    }

    public function show(string $slug): View
    {
        $article = Article::with(['category', 'author'])
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        $article->increment('views_count');

        $relatedArticles = Article::with(['category', 'author'])
            ->published()
            ->where('category_id', $article->category_id)
            ->where('id', '!=', $article->id)
            ->orderByDesc('published_at')
            ->take(3)
            ->get();

        $categories = Category::withCount(['articles' => fn ($q) => $q->published()])
            ->orderBy('name')
            ->get();

        return view('blog.show', compact('article', 'relatedArticles', 'categories'));
    }

    public function subscribe(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'interest' => ['nullable', 'in:job_seeker,employer,both'],
        ]);

        Subscriber::updateOrCreate(
            ['email' => strtolower($validated['email'])],
            ['interest' => $validated['interest'] ?? 'both']
        );

        return back()->with('newsletter_success', 'Thank you for subscribing! You will receive our weekly hiring insights and early access when the DhiHired platform launches.');
    }
}
