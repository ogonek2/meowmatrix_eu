<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\Faq;
use App\Models\Portfolio;
use App\Models\Service;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        $services = Service::query()
            ->active()
            ->roots()
            ->inMainList()
            ->ordered()
            ->with(['children' => fn ($q) => $q->active()->ordered()])
            ->get();

        return view('site.services.index', [
            'services' => $services,
            'breadcrumbs' => [
                ['label' => 'Home', 'url' => route('home')],
                ['label' => 'Services', 'url' => route('services.index')],
            ],
            'seo' => [
                'title' => 'Web Development Services | E-commerce, Platforms, Laravel + Vue',
                'description' => 'Explore MEOWMATRIX services for European teams: custom e-commerce, web platforms, UX/UI, full-stack development, technical SEO, and ongoing support.',
                'canonical' => '/services',
            ],
        ]);
    }

    public function show(string $slug, ?string $child = null): View
    {
        $parent = Service::query()->active()->roots()->where('slug', $slug)->firstOrFail();

        if ($child) {
            $service = Service::query()
                ->active()
                ->where('parent_id', $parent->id)
                ->where('slug', $child)
                ->firstOrFail();
            $service->setRelation('parent', $parent);
        } else {
            $service = $parent->load(['children' => fn ($q) => $q->active()->ordered()]);
        }

        $description = $service->meta_description
            ?: Str::limit(trim(strip_tags((string) ($service->lead ?: $service->description))), 160);

        $breadcrumbs = [
            ['label' => 'Home', 'url' => route('home')],
            ['label' => 'Services', 'url' => route('services.index')],
        ];
        if ($service->parent_id) {
            $breadcrumbs[] = ['label' => $parent->title, 'url' => route('services.show', $parent->slug)];
        }
        $breadcrumbs[] = ['label' => $service->title, 'url' => route('services.show', $service->parent_id ? [$parent->slug, $service->slug] : $service->slug)];

        return view('site.services.show', [
            'service' => $service,
            'parent' => $parent,
            'faqs' => Faq::query()->active()->ordered()->limit(5)->get(),
            'relatedCases' => Portfolio::query()->active()->forMarket()->ordered()->limit(3)->get(),
            'relatedPosts' => BlogPost::query()->published()->forMarket()->ordered()->limit(3)->get(),
            'relatedServices' => Service::query()
                ->active()
                ->roots()
                ->inMainList()
                ->where('id', '!=', $parent->id)
                ->ordered()
                ->limit(4)
                ->get(),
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
