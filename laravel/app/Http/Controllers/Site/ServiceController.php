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

class ServiceController extends Controller
{
    use LocalizesContent;

    public function index(): View
    {
        $services = Service::query()
            ->active()
            ->roots()
            ->inMainList()
            ->ordered()
            ->with(['children' => fn ($q) => $q->active()->ordered()])
            ->get();

        $this->localizeCollection($services);
        foreach ($services as $service) {
            $this->localizeCollection($service->children);
        }

        return view('site.services.index', [
            'services' => $services,
            'breadcrumbs' => [
                ['label' => __('Home'), 'url' => locale_route('home')],
                ['label' => __('Services'), 'url' => locale_route('services.index')],
            ],
            'seo' => [
                'title' => __('Web Development Services | E-commerce, Platforms, Laravel + Vue'),
                'description' => __('Explore MEOWMATRIX services for European teams: custom e-commerce, web platforms, UX/UI, full-stack development, technical SEO, and ongoing support.'),
                'canonical' => '/services',
            ],
        ]);
    }

    public function show(string $slug, ?string $child = null): View
    {
        $parent = Service::query()->active()->roots()->where('slug', $slug)->firstOrFail();
        $this->localizeModel($parent);

        if ($child) {
            $service = Service::query()
                ->active()
                ->where('parent_id', $parent->id)
                ->where('slug', $child)
                ->firstOrFail();
            $service->setRelation('parent', $parent);
            $this->localizeModel($service);
        } else {
            $service = $parent->load(['children' => fn ($q) => $q->active()->ordered()]);
            $this->localizeCollection($service->children);
        }

        $description = $service->meta_description
            ?: Str::limit(trim(strip_tags((string) ($service->lead ?: $service->description))), 160);

        $breadcrumbs = [
            ['label' => __('Home'), 'url' => locale_route('home')],
            ['label' => __('Services'), 'url' => locale_route('services.index')],
        ];
        if ($service->parent_id) {
            $breadcrumbs[] = ['label' => $parent->title, 'url' => locale_route('services.show', $parent->slug)];
        }
        $breadcrumbs[] = ['label' => $service->title, 'url' => locale_route('services.show', $service->parent_id ? [$parent->slug, $service->slug] : $service->slug)];

        $faqs = $this->localizeCollection(Faq::query()->active()->ordered()->limit(5)->get());
        $relatedCases = $this->localizeCollection(Portfolio::query()->active()->forMarket()->ordered()->limit(3)->get());
        $relatedPosts = $this->localizeCollection(BlogPost::query()->published()->forMarket()->ordered()->limit(3)->get());
        $relatedServices = $this->localizeCollection(Service::query()
            ->active()
            ->roots()
            ->inMainList()
            ->where('id', '!=', $parent->id)
            ->ordered()
            ->limit(4)
            ->get());

        return view('site.services.show', [
            'service' => $service,
            'parent' => $parent,
            'faqs' => $faqs,
            'relatedCases' => $relatedCases,
            'relatedPosts' => $relatedPosts,
            'relatedServices' => $relatedServices,
            'breadcrumbs' => $breadcrumbs,
            'seo' => [
                'title' => $service->meta_title ?: ($service->title.' | MEOWMATRIX'),
                'description' => $description,
                'canonical' => '/services/'.$service->path,
                'og_image' => $service->imageUrl(),
            ],
        ]);
    }
}
