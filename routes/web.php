<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SeoController;
use Illuminate\Support\Facades\Route;

// Phase 1: Hiring & Career Editorial Hub
Route::get('/', [BlogController::class, 'index'])->name('home');
Route::get('/category/{slug}', [BlogController::class, 'category'])->name('blog.category');
Route::get('/articles/{slug}', [BlogController::class, 'show'])->name('blog.show');
Route::post('/subscribe', [BlogController::class, 'subscribe'])->name('blog.subscribe');

// AdSense Compliance & Trust Pages
Route::get('/about', [PageController::class, 'about'])->name('pages.about');
Route::get('/contact', [PageController::class, 'contact'])->name('pages.contact');
Route::post('/contact', [PageController::class, 'submitContact'])->name('pages.contact.submit');
Route::get('/privacy-policy', [PageController::class, 'privacyPolicy'])->name('pages.privacy');
Route::get('/terms-of-service', [PageController::class, 'terms'])->name('pages.terms');
Route::get('/editorial-policy', [PageController::class, 'editorialPolicy'])->name('pages.editorial');
Route::get('/disclaimer', [PageController::class, 'disclaimer'])->name('pages.disclaimer');

// Technical SEO & AdSense Verification Endpoints
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('seo.sitemap');
Route::get('/ads.txt', [SeoController::class, 'adsTxt'])->name('seo.ads');
Route::get('/robots.txt', [SeoController::class, 'robotsTxt'])->name('seo.robots');
