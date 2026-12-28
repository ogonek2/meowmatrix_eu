<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\Faq;
use App\Models\Portfolio;
use App\Models\Service;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Support\LocalizesContent;
use App\Support\Market;
use Illuminate\View\View;

class HomeController extends Controller
{
    use LocalizesContent;

    public function __invoke(): View
    {
        $market = Market::current();

        $services = Service::query()
            ->active()
            ->roots()
            ->inMainList()
            ->ordered()
            ->with(['children' => fn ($q) => $q->active()->ordered()->limit(6)])
            ->limit(8)
            ->get();
        $this->localizeCollection($services);
        foreach ($services as $service) {
            $this->localizeCollection($service->children);
        }

        return view('site.home', [
            'market' => $market,
            'services' => $services,
            'cases' => $this->localizeCollection(Portfolio::query()->active()->forMarket()->ordered()->limit(6)->get()),
            'posts' => $this->localizeCollection(BlogPost::query()->published()->forMarket()->ordered()->limit(3)->get()),
            'testimonials' => $this->localizeCollection(Testimonial::query()->active()->ordered()->limit(8)->get()),
            'team' => $this->localizeCollection(TeamMember::query()->active()->ordered()->limit(8)->get()),
            'faqs' => $this->localizeCollection(Faq::query()->active()->ordered()->limit(6)->get()),
            'seo' => [
                'title' => Market::copy('home_title', $market['copy']['home_title'] ?? 'Web Development Agency in Europe | MEOWMATRIX'),
                'description' => Market::copy('home_description', $market['copy']['home_description'] ?? ''),
                'canonical' => '/',
                'og_image' => Market::url('/images/og-default.png'),
                'og_image_alt' => 'MEOWMATRIX — European web & product studio',
            ],
        ]);
    }
}
