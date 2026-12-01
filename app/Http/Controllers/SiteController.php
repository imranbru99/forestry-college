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

        return back()->with('success', 'Thanks! Canopywell will follow up within one business day.');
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
            'forestry-admissions' => [
                'title' => 'Forestry Admissions',
                'summary' => 'Forestry Admissions intake with ERP tracking.',
                'body' => 'Canopywell forestry admissions desks log prerequisites, adviser notes, and billing codes on one student record.',
                'image' => 'https://images.unsplash.com/photo-1441974231531-c6227db76b6e?auto=format&fit=crop&w=1600&q=80',
            ],
            'forestry-degree-programs' => [
                'title' => 'Forestry Degree Programs',
                'summary' => 'Forestry Degree Programs intake with ERP tracking.',
                'body' => 'Canopywell forestry degree programs desks log prerequisites, adviser notes, and billing codes on one student record.',
                'image' => 'https://images.unsplash.com/photo-1511497587198-23adc21465f3?auto=format&fit=crop&w=1600&q=80',
            ],
            'timber-field-practicum' => [
                'title' => 'Timber Field Practicum',
                'summary' => 'Timber Field Practicum intake with ERP tracking.',
                'body' => 'Canopywell timber field practicum desks log prerequisites, adviser notes, and billing codes on one student record.',
                'image' => 'https://images.unsplash.com/photo-1513836279014-a89f7a068be7?auto=format&fit=crop&w=1600&q=80',
            ],
            'conservation-clinic-desk' => [
                'title' => 'Conservation Clinic Desk',
                'summary' => 'Conservation Clinic Desk intake with ERP tracking.',
                'body' => 'Canopywell conservation clinic desk desks log prerequisites, adviser notes, and billing codes on one student record.',
                'image' => 'https://images.unsplash.com/photo-1448375240626-882709edb190?auto=format&fit=crop&w=1600&q=80',
            ],
            'campus-housing-registrar' => [
                'title' => 'Campus Housing & Registrar',
                'summary' => 'Campus Housing & Registrar intake with ERP tracking.',
                'body' => 'Canopywell campus housing & registrar desks log prerequisites, adviser notes, and billing codes on one student record.',
                'image' => 'https://images.unsplash.com/photo-1473444414559-35f9eeed90ef?auto=format&fit=crop&w=1600&q=80',
            ],
            'continuing-forestry-education' => [
                'title' => 'Continuing Forestry Education',
                'summary' => 'Continuing Forestry Education intake with ERP tracking.',
                'body' => 'Canopywell continuing forestry education desks log prerequisites, adviser notes, and billing codes on one student record.',
                'image' => 'https://images.unsplash.com/photo-1511497587198-23adc21465f3?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
