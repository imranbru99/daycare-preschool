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

        return back()->with('success', 'Thanks! Nestgrove will follow up within one business day.');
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
            'infant-care' => [
                'title' => 'Infant Care',
                'summary' => 'Nurturing rooms with nap logs and feeding notes.',
                'body' => 'Nestgrove keeps daily journals on the enrollment so parents see the full day.',
                'image' => 'https://images.unsplash.com/photo-1587654780291-39c9404d746b?auto=format&fit=crop&w=1600&q=80',
            ],
            'toddler-room' => [
                'title' => 'Toddler Room',
                'summary' => 'Play-based exploration with ratio-aware staffing.',
                'body' => 'Toddler jobs track milestones and supply checkouts together.',
                'image' => 'https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?auto=format&fit=crop&w=1600&q=80',
            ],
            'preschool-readiness' => [
                'title' => 'Preschool Readiness',
                'summary' => 'Pre-K skills with kindergarten-bridge activities.',
                'body' => 'Preschool enrollments store progress notes for conference nights.',
                'image' => 'https://images.unsplash.com/photo-1567057419565-6710bb3c826b?auto=format&fit=crop&w=1600&q=80',
            ],
            'extended-day' => [
                'title' => 'Extended Day',
                'summary' => 'Early drop-off and late pickup coverage.',
                'body' => 'Extended seats keep attendance honest for working parents.',
                'image' => 'https://images.unsplash.com/photo-1596464716127-f2a82984de30?auto=format&fit=crop&w=1600&q=80',
            ],
            'summer-enrichment' => [
                'title' => 'Summer Enrichment',
                'summary' => 'Seasonal camps with theme weeks.',
                'body' => 'Summer jobs manage waitlists, invoices, and activity kits.',
                'image' => 'https://images.unsplash.com/photo-1544776193-352d25ca82cd?auto=format&fit=crop&w=1600&q=80',
            ],
            'parent-workshop' => [
                'title' => 'Parent Workshop',
                'summary' => 'Evening sessions on sleep, meals, and transitions.',
                'body' => 'Workshops help families align home routines with room practices.',
                'image' => 'https://images.unsplash.com/photo-1476703993599-0035a21b17a9?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
