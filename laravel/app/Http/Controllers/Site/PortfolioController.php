<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\Faq;
use App\Models\Portfolio;
use App\Models\Service;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function index(): View
    {
        return view('site.portfolio.index', [
            'items' => Portfolio::query()->active()->forMarket()->ordered()->paginate(12),
            'breadcrumbs' => [
                ['label' => 'Home', 'url' => route('home')],
                ['label' => 'Cases', 'url' => route('cases.index')],
            ],
            'seo' => [
                'title' => 'Case Studies & Portfolio | MEOWMATRIX',
                'description' => 'Selected product and e-commerce case studies delivered by MEOWMATRIX for teams across Europe and beyond. Demo concepts are clearly labelled.',
                'canonical' => '/cases',
            ],
        ]);
    }

    public function show(string $slug): View
    {
        $item = Portfolio::query()->active()->forMarket()->where('slug', $slug)->firstOrFail();

        return view('site.portfolio.show', [
            'item' => $item,
            'related' => Portfolio::query()
                ->active()
                ->forMarket()
                ->where('id', '!=', $item->id)
                ->ordered()
                ->limit(3)
                ->get(),
            'relatedServices' => Service::query()->active()->roots()->inMainList()->ordered()->limit(4)->get(),
            'relatedPosts' => BlogPost::query()->published()->forMarket()->ordered()->limit(3)->get(),
            'faqs' => Faq::query()->active()->ordered()->limit(4)->get(),
            'breadcrumbs' => [
                ['label' => 'Home', 'url' => route('home')],
                ['label' => 'Cases', 'url' => route('cases.index')],
                ['label' => $item->title, 'url' => route('cases.show', $item->slug)],
            ],
            'seo' => [
                'title' => $item->meta_title ?: ($item->title.($item->is_demo ? ' | Demo case' : ' | Case Study')),
                'description' => $item->meta_description
                    ?: Str::limit(trim(strip_tags((string) $item->description)), 160),
                'canonical' => '/cases/'.$item->slug,
                'og_image' => $item->imageUrl(),
                'og_type' => 'article',
            ],
        ]);
    }
}
