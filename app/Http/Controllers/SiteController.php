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

        return back()->with('success', 'Thanks! Clipwright will follow up within one business day.');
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
            'barbering-fundamentals' => [
                'title' => 'Barbering Fundamentals',
                'summary' => 'Core cutting, sanitation, and client consult skills for new apprentices.',
                'body' => 'Clipwright sequences theory and floor time so fundamentals stay board-aligned.',
                'image' => 'https://images.unsplash.com/photo-1503951914875-452162b0f3f1?auto=format&fit=crop&w=1600&q=80',
            ],
            'advanced-fade-lab' => [
                'title' => 'Advanced Fade Lab',
                'summary' => 'Blend, taper, and skin-fade stations with instructor scoring.',
                'body' => 'Fade labs document before/after notes and guard sequences on the enrollment.',
                'image' => 'https://images.unsplash.com/photo-1621605815971-fbc98d665033?auto=format&fit=crop&w=1600&q=80',
            ],
            'hot-towel-shave-clinic' => [
                'title' => 'Hot Towel Shave Clinic',
                'summary' => 'Traditional shave service with sanitation and guest booking.',
                'body' => 'Shave clinics track towel kits and guest outcomes for portfolio hours.',
                'image' => 'https://images.unsplash.com/photo-1599351431202-1e0f0137899a?auto=format&fit=crop&w=1600&q=80',
            ],
            'shop-floor-apprenticeship' => [
                'title' => 'Shop-Floor Apprenticeship',
                'summary' => 'Supervised chair blocks inside partner shop schedules.',
                'body' => 'Apprenticeship seats log chair hours and mentor feedback on one job.',
                'image' => 'https://images.unsplash.com/photo-1585747860715-2ba37e788b70?auto=format&fit=crop&w=1600&q=80',
            ],
            'board-exam-prep' => [
                'title' => 'Board Exam Prep',
                'summary' => 'Written and practical board coaching with timed stations.',
                'body' => 'Prep blocks score weak skills before exam registration.',
                'image' => 'https://images.unsplash.com/photo-1622286342621-4bd786c2447c?auto=format&fit=crop&w=1600&q=80',
            ],
            'business-of-barbering' => [
                'title' => 'Business of Barbering',
                'summary' => 'Booth rental math, retail, and client retention workshops.',
                'body' => 'Business workshops help graduates plan shop economics without guesswork.',
                'image' => 'https://images.unsplash.com/photo-1621607512214-68297480165e?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
