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
        return view('site.home', [
            'services' => Service::query()
                ->active()
                ->roots()
                ->inMainList()
                ->ordered()
                ->with(['children' => fn ($q) => $q->active()->ordered()->limit(6)])
                ->limit(8)
                ->get(),
            'cases' => Portfolio::query()->active()->ordered()->limit(6)->get(),
            'posts' => BlogPost::query()->published()->ordered()->limit(3)->get(),
            'testimonials' => Testimonial::query()->active()->ordered()->limit(8)->get(),
            'team' => TeamMember::query()->active()->ordered()->limit(8)->get(),
            'faqs' => Faq::query()->active()->ordered()->limit(6)->get(),
            'seo' => [
                'title' => 'Web Development Agency in Europe | MEOWMATRIX',
                'description' => 'Ukrainian product studio working with European teams on e-commerce, web platforms, and growth-ready applications with Laravel, Vue, React, Next.js, and Nuxt.',
                'canonical' => '/',
                'og_image' => site_url('/images/og-default.png'),
                'og_image_alt' => 'MEOWMATRIX — European web & product studio',
            ],
        ]);
    }
}
