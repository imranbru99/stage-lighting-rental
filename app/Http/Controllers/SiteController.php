<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\KnowledgeArticle;
use App\Models\Post;
use App\Services\AiService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->take(3)->get();

        return view('pages.home', compact('posts'));
    }

    public function services(): View
    {
        return view('pages.services');
    }

    public function serviceShow(string $slug): View
    {
        $services = $this->serviceCatalog();
        abort_unless(isset($services[$slug]), 404);

        return view('services.show', [
            'slug' => $slug,
            'service' => $services[$slug],
            'services' => $services,
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function contactStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::query()->create($data);

        return back()->with('success', 'Thanks! Luxrig will follow up within one business day.');
    }

    public function blog(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->paginate(9);

        return view('blog.index', compact('posts'));
    }

    public function blogShow(string $slug): View
    {
        $post = Post::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('blog.show', compact('post'));
    }

    public function knowledge(): View
    {
        $articles = KnowledgeArticle::query()->where('is_published', true)->orderBy('category')->orderBy('title')->get()->groupBy('category');

        return view('kb.index', compact('articles'));
    }

    public function knowledgeShow(string $slug): View
    {
        $article = KnowledgeArticle::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('kb.show', compact('article'));
    }

    public function chat(Request $request, AiService $ai)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'session_id' => ['nullable', 'string', 'max:80'],
        ]);

        $result = $ai->chat($data['message'], $data['session_id'] ?? null);

        return response()->json($result);
    }

    /** @return array<string, array<string, string>> */
    protected function serviceCatalog(): array
    {
        return [
            'led-wash-pack' => [
                'title' => 'LED Wash Pack',
                'summary' => 'Color washes for stages, churches, and corporate rooms.',
                'body' => 'Packs include power distro notes and gel-free color presets.',
                'image' => 'https://images.unsplash.com/photo-1501281668745-f7f57925c3b4?auto=format&fit=crop&w=1600&q=80',
            ],
            'moving-head-pack' => [
                'title' => 'Moving Head Pack',
                'summary' => 'Spot and wash movers for concerts and festivals.',
                'body' => 'Movers ship with clamp counts and DMX address sheets.',
                'image' => 'https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?auto=format&fit=crop&w=1600&q=80',
            ],
            'lighting-console' => [
                'title' => 'Lighting Console',
                'summary' => 'Consoles with show-file handoff templates for resident techs.',
                'body' => 'Consoles include backup USB notes and network tips.',
                'image' => 'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?auto=format&fit=crop&w=1600&q=80',
            ],
            'truss-package' => [
                'title' => 'Truss Package',
                'summary' => 'Straight and corner truss with base plates for ground support.',
                'body' => 'Truss jobs document span notes for lighting and soft goods.',
                'image' => 'https://images.unsplash.com/photo-1459749411177-039905411ded?auto=format&fit=crop&w=1600&q=80',
            ],
            'tech-support' => [
                'title' => 'Tech Support',
                'summary' => 'On-site tech hours for focus, patch, and cue playback.',
                'body' => 'Tech appointments capture call times and venue contacts.',
                'image' => 'https://images.unsplash.com/photo-1470229722913-7c0e2dbbafd3?auto=format&fit=crop&w=1600&q=80',
            ],
            'strike-return' => [
                'title' => 'Strike & Return',
                'summary' => 'Post-show teardown with fixture counts and damage notes.',
                'body' => 'Strike logs missing clamps before deposits close.',
                'image' => 'https://images.unsplash.com/photo-1540039155733-5bb30b53aa14?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
