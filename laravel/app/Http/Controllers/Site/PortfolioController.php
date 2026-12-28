<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\Faq;
use App\Models\Portfolio;
use App\Models\Service;
use App\Support\LocalizesContent;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    use LocalizesContent;

    public function index(): View
    {
        $items = Portfolio::query()->active()->forMarket()->ordered()->paginate(12);
        $this->localizeCollection($items->getCollection());

        return view('site.portfolio.index', [
            'items' => $items,
            'breadcrumbs' => [
                ['label' => __('Home'), 'url' => locale_route('home')],
                ['label' => __('Cases'), 'url' => locale_route('cases.index')],
            ],
            'seo' => [
                'title' => __('Case Studies & Portfolio | MEOWMATRIX'),
                'description' => __('Selected product and e-commerce case studies delivered by MEOWMATRIX for teams across Europe and beyond. Demo concepts are clearly labelled.'),
                'canonical' => '/cases',
            ],
        ]);
    }

    public function show(string $slug): View
    {
        $item = Portfolio::query()->active()->forMarket()->where('slug', $slug)->firstOrFail();
        $this->localizeModel($item);

        return view('site.portfolio.show', [
            'item' => $item,
            'related' => $this->localizeCollection(Portfolio::query()
                ->active()
                ->forMarket()
                ->where('id', '!=', $item->id)
                ->ordered()
                ->limit(3)
                ->get()),
            'relatedServices' => $this->localizeCollection(Service::query()->active()->roots()->inMainList()->ordered()->limit(4)->get()),
            'relatedPosts' => $this->localizeCollection(BlogPost::query()->published()->forMarket()->ordered()->limit(3)->get()),
            'faqs' => $this->localizeCollection(Faq::query()->active()->ordered()->limit(4)->get()),
            'breadcrumbs' => [
                ['label' => __('Home'), 'url' => locale_route('home')],
                ['label' => __('Cases'), 'url' => locale_route('cases.index')],
                ['label' => $item->title, 'url' => locale_route('cases.show', $item->slug)],
            ],
            'seo' => [
                'title' => $item->meta_title ?: ($item->title.($item->is_demo ? ' | '.__('Demo case') : ' | '.__('Case Study'))),
                'description' => $item->meta_description
                    ?: Str::limit(trim(strip_tags((string) $item->description)), 160),
                'canonical' => '/cases/'.$item->slug,
                'og_image' => $item->imageUrl(),
                'og_type' => 'article',
            ],
        ]);
    }
}
