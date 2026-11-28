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

        return back()->with('success', 'Thanks! Ridgepasture will follow up within one business day.');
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
            'full-care-board' => [
                'title' => 'Full-Care Board',
                'summary' => 'Stall, daily turnout, stall cleaning, and feed program with owner updates.',
                'body' => 'Full-care includes documented feed sheets and turnout groups so every shift feeds the same horse the same way.',
                'image' => 'https://images.unsplash.com/photo-1553284965-83fd3e82fa5a?auto=format&fit=crop&w=1600&q=80',
            ],
            'pasture-board' => [
                'title' => 'Pasture Board',
                'summary' => 'Field board with shelter access and basic wellness checks.',
                'body' => 'Pasture board suits easy keepers who thrive outside — we still log group mates and water checks.',
                'image' => 'https://images.unsplash.com/photo-1598974357801-cbca100e65d3?auto=format&fit=crop&w=1600&q=80',
            ],
            'arena-membership' => [
                'title' => 'Arena Membership',
                'summary' => 'Scheduled indoor/outdoor arena access for boarders and approved riders.',
                'body' => 'Arena slots are booked in the ERP so lessons and free-rides do not collide.',
                'image' => 'https://images.unsplash.com/photo-1511886929837-354d827aa814?auto=format&fit=crop&w=1600&q=80',
            ],
            'blanketing-program' => [
                'title' => 'Blanketing Program',
                'summary' => 'Seasonal blanket on/off with weather notes on the stall card.',
                'body' => 'Blanketing follows temperature thresholds you set — changes are logged per horse.',
                'image' => 'https://images.unsplash.com/photo-1566251037378-85b29b629f63?auto=format&fit=crop&w=1600&q=80',
            ],
            'trailering-coord' => [
                'title' => 'Trailering Coordination',
                'summary' => 'Haul scheduling for vet, show, and farrier off-property visits.',
                'body' => 'We coordinate trailer windows with your provider so barn staff know when horses leave and return.',
                'image' => 'https://images.unsplash.com/photo-1450052599501-2c1d8d0d4b8e?auto=format&fit=crop&w=1600&q=80',
            ],
            'guest-stall' => [
                'title' => 'Guest Stall Night',
                'summary' => 'Overnight stalls for visiting horses with feed and bedding options.',
                'body' => 'Guest stalls get temporary feed sheets so visitors are not guessing grain amounts at 6am.',
                'image' => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
