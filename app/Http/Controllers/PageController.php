<?php

namespace App\Http\Controllers;

use App\Models\Author;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    public function about(): View
    {
        $authors = Author::orderBy('name')->get();

        return view('pages.about', compact('authors'));
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function submitContact(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['required', 'string', 'min:3', 'max:180'],
            'message' => ['required', 'string', 'min:10', 'max:4000'],
        ]);

        ContactMessage::create([
            ...$validated,
            'ip_address' => $request->ip(),
        ]);

        return back()->with('contact_success', 'Your message has been received. Our editorial team typically responds within 1–2 business days.');
    }

    public function privacyPolicy(): View
    {
        return view('pages.privacy-policy');
    }

    public function terms(): View
    {
        return view('pages.terms');
    }

    public function editorialPolicy(): View
    {
        return view('pages.editorial-policy');
    }

    public function disclaimer(): View
    {
        return view('pages.disclaimer');
    }
}
