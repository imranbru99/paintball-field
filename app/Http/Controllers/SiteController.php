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

        return back()->with('success', 'Thanks! Splattridge will follow up within one business day.');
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
            'open-field-day' => [
                'title' => 'Open Field Day',
                'summary' => 'Walk-on days with chrono gates and staged bunkers.',
                'body' => 'Splattridge assigns fields by player count and logs chrono results on the day sheet.',
                'image' => 'https://images.unsplash.com/photo-1628771065518-0d82f1935462?auto=format&fit=crop&w=1600&q=80',
            ],
            'private-field-rental' => [
                'title' => 'Private Field Rental',
                'summary' => 'Exclusive field blocks for teams and corporate groups.',
                'body' => 'Private rentals lock bunkers and refs so rival squads stay off your map.',
                'image' => 'https://images.unsplash.com/photo-1551698618-1dfe5d97d256?auto=format&fit=crop&w=1600&q=80',
            ],
            'scenario-event' => [
                'title' => 'Scenario Event',
                'summary' => 'Story-driven weekends with objectives and paint staging.',
                'body' => 'Scenario events invoice entry, paint cases, and ref hours as one job.',
                'image' => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?auto=format&fit=crop&w=1600&q=80',
            ],
            'marker-rental-kit' => [
                'title' => 'Marker Rental Kit',
                'summary' => 'Marker, mask, and hopper kits for walk-ons.',
                'body' => 'Rental kits pull from inventory so empty racks show before gate open.',
                'image' => 'https://images.unsplash.com/photo-1461896836934-ffe607ba6851?auto=format&fit=crop&w=1600&q=80',
            ],
            'paint-case-order' => [
                'title' => 'Paint Case Order',
                'summary' => 'Tournament-grade paint cases staged for your booking.',
                'body' => 'Paint orders reserve cases so weekends do not sell out mid-day.',
                'image' => 'https://images.unsplash.com/photo-1517649763962-0c623066027b?auto=format&fit=crop&w=1600&q=80',
            ],
            'air-fill-station' => [
                'title' => 'Air Fill Station',
                'summary' => 'High-pressure fills logged per player visit.',
                'body' => 'Air fills track tank serials and pressure notes on the customer record.',
                'image' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
