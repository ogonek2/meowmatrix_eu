<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Faq;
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

        return view('site.services.show', [
            'service' => $service,
            'parent' => $parent,
            'faqs' => Faq::query()->active()->ordered()->limit(5)->get(),
            'seo' => [
                'title' => $service->meta_title ?: ($service->title.' | MEOWMATRIX'),
                'description' => $description,
                'canonical' => '/services/'.$service->path,
            ],
        ]);
    }
}
