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

        return back()->with('success', 'Thanks! Slatepeak will follow up within one business day.');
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
            'record' => [
                'title' => 'Delivery Route Planner',
                'category' => 'Restaurant',
                'blurb' => 'Stop, Route, Window start, Ticket, Allergy, Amount',
                'body' => 'Beacondesk records Delivery Route Planner for Delivery Route Planner in Busan.',
                'image' => '',
            ],
            'party' => [
                'title' => 'Accounts · Delivery Route Planner',
                'category' => 'Restaurant',
                'blurb' => 'Guest, Favourite dish, Usual covers, Account, Customer since, Window start',
                'body' => 'Beacondesk records Accounts · Delivery Route Planner for Delivery Route Planner in Busan.',
                'image' => '',
            ],
            'cash' => [
                'title' => 'Money · Beacondesk',
                'category' => 'Restaurant',
                'blurb' => 'Money record, Net, Method, Money state, Chase on, Receipt sent',
                'body' => 'Beacondesk records Money · Beacondesk for Delivery Route Planner in Busan.',
                'image' => '',
            ],
            'crew' => [
                'title' => 'Crew · Busan',
                'category' => 'Restaurant',
                'blurb' => 'Person, Hired, Hours this week, Active, Skill, Emergency contact',
                'body' => 'Beacondesk records Crew · Busan for Delivery Route Planner in Busan.',
                'image' => '',
            ],
            'supply' => [
                'title' => 'Suppliers · Delivery Route Planner',
                'category' => 'Restaurant',
                'blurb' => 'Supplier, Lead days, Supplier contact, Minimum order, Contract until, Supply note',
                'body' => 'Beacondesk records Suppliers · Delivery Route Planner for Delivery Route Planner in Busan.',
                'image' => '',
            ],
            'diary' => [
                'title' => 'Diary · Beacondesk',
                'category' => 'Restaurant',
                'blurb' => 'Entry, Closed, Severity, Witness, Minutes, Next step',
                'body' => 'Beacondesk records Diary · Beacondesk for Delivery Route Planner in Busan.',
                'image' => '',
            ],
        ];
    }
}
