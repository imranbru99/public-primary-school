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

        return back()->with('success', 'Thanks! Commonside will follow up within one business day.');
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
            'district-enrollment' => [
                'title' => 'District Enrollment Window',
                'summary' => 'District Enrollment Window with ERP-tracked intake.',
                'body' => 'Commonside district enrollment window desks log pupil notes, guardian contacts, and billing codes on one enrollment record.',
                'image' => 'https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80',
            ],
            'boundary-placement' => [
                'title' => 'Boundary Placement Review',
                'summary' => 'Boundary Placement Review with ERP-tracked intake.',
                'body' => 'Commonside boundary placement review desks log pupil notes, guardian contacts, and billing codes on one enrollment record.',
                'image' => 'https://images.unsplash.com/photo-1503676260728-1c00da237a0e?auto=format&fit=crop&w=1600&q=80',
            ],
            'standards-literacy' => [
                'title' => 'Standards Literacy Block',
                'summary' => 'Standards Literacy Block with ERP-tracked intake.',
                'body' => 'Commonside standards literacy block desks log pupil notes, guardian contacts, and billing codes on one enrollment record.',
                'image' => 'https://images.unsplash.com/photo-1588072432836-e10032774350?auto=format&fit=crop&w=1600&q=80',
            ],
            'parent-conference' => [
                'title' => 'Parent-Teacher Conference',
                'summary' => 'Parent-Teacher Conference with ERP-tracked intake.',
                'body' => 'Commonside parent-teacher conference desks log pupil notes, guardian contacts, and billing codes on one enrollment record.',
                'image' => 'https://images.unsplash.com/photo-1577896854776-1c14d1b15f0b?auto=format&fit=crop&w=1600&q=80',
            ],
            'community-aftercare' => [
                'title' => 'Community After-School',
                'summary' => 'Community After-School with ERP-tracked intake.',
                'body' => 'Commonside community after-school desks log pupil notes, guardian contacts, and billing codes on one enrollment record.',
                'image' => 'https://images.unsplash.com/photo-1427504497887-31862cef1f4a?auto=format&fit=crop&w=1600&q=80',
            ],
            'summer-bridge' => [
                'title' => 'Summer Learning Bridge',
                'summary' => 'Summer Learning Bridge with ERP-tracked intake.',
                'body' => 'Commonside summer learning bridge desks log pupil notes, guardian contacts, and billing codes on one enrollment record.',
                'image' => 'https://images.unsplash.com/photo-1497633762265-9d179a990aa6?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
