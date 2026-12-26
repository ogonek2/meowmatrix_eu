<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\Faq;
use App\Models\Portfolio;
use App\Models\Service;
use App\Models\TeamMember;
use App\Models\Testimonial;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $market = \App\Support\Market::current();

        return view('site.home', [
            'market' => $market,
            'services' => Service::query()
                ->active()
                ->roots()
                ->inMainList()
                ->ordered()
                ->with(['children' => fn ($q) => $q->active()->ordered()->limit(6)])
                ->limit(8)
                ->get(),
            'cases' => Portfolio::query()->active()->forMarket()->ordered()->limit(6)->get(),
            'posts' => BlogPost::query()->published()->forMarket()->ordered()->limit(3)->get(),
            'testimonials' => Testimonial::query()->active()->ordered()->limit(8)->get(),
            'team' => TeamMember::query()->active()->ordered()->limit(8)->get(),
            'faqs' => Faq::query()->active()->ordered()->limit(6)->get(),
            'seo' => [
                'title' => $market['copy']['home_title'] ?? 'Web Development Agency in Europe | MEOWMATRIX',
                'description' => $market['copy']['home_description'] ?? 'Ukrainian product studio working with European teams on e-commerce, web platforms, and growth-ready applications with Laravel, Vue, React, Next.js, and Nuxt.',
                'canonical' => '/',
                'og_image' => site_url('/images/og-default.png'),
                'og_image_alt' => 'MEOWMATRIX — European web & product studio',
            ],
        ]);
    }
}
