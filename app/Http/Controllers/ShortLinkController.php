<?php

namespace App\Http\Controllers;

use App\Models\ShortLink;
use App\Models\Visit;
use Illuminate\Http\Request;

class ShortLinkController extends Controller
{
    /**
     * Display the landing page with recent shortened links.
     */
    public function index()
    {
        $recentLinks = session()->get('recent_links', []);

        return view('welcome', compact('recentLinks'));
    }

    /**
     * Create a new short link.
     */
    public function store(Request $request)
    {
        $request->validate([
            'original_url' => ['required', 'url', 'max:2048'],
            'custom_code' => ['nullable', 'alpha_dash', 'min:3', 'max:30', 'unique:short_links,code'],
        ], [
            'original_url.required' => 'Укажите оригинальную ссылку.',
            'original_url.url' => 'Укажите корректный URL адрес.',
            'custom_code.alpha_dash' => 'Короткий код может содержать только буквы, цифры, дефис и подчеркивание.',
            'custom_code.unique' => 'Этот короткий код уже занят.',
            'custom_code.min' => 'Короткий код должен быть не менее 3 символов.',
            'custom_code.max' => 'Короткий код должен быть не более 30 символов.',
        ]);

        $code = $request->filled('custom_code')
            ? $request->input('custom_code')
            : ShortLink::generateUniqueCode();

        $shortLink = ShortLink::create([
            'user_id' => auth()->id(),
            'original_url' => $request->input('original_url'),
            'code' => $code,
        ]);

        // Add to session for guest preview
        $recentLinks = session()->get('recent_links', []);
        array_unshift($recentLinks, [
            'code' => $shortLink->code,
            'original_url' => $shortLink->original_url,
            'short_url' => url($shortLink->code),
            'created_at' => $shortLink->created_at->toDateTimeString(),
        ]);
        
        // Keep only last 10 entries in session
        $recentLinks = array_slice($recentLinks, 0, 10);
        session()->put('recent_links', $recentLinks);

        return back()->with('success_code', $shortLink->code);
    }

    /**
     * Redirect to original URL and log statistics.
     */
    public function redirect(string $code)
    {
        $shortLink = ShortLink::where('code', $code)->firstOrFail();

        // Record the visit
        Visit::create([
            'short_link_id' => $shortLink->id,
            'ip_address' => request()->ip(),
            'visited_at' => now(),
        ]);

        return redirect()->away($shortLink->original_url, 302);
    }
}
