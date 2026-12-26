<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use Illuminate\View\View;

class PageController extends Controller
{
    public function howWeWork(): View
    {
        return view('site.pages.how-we-work', [
            'seo' => [
                'title' => 'How We Work | Discovery, Scope, Delivery',
                'description' => 'See how MEOWMATRIX plans, designs, and develops digital products: discovery, architecture, implementation, QA, launch, and growth support.',
                'canonical' => '/how-we-work',
            ],
        ]);
    }

    public function faq(): View
    {
        return view('site.pages.faq', [
            'faqs' => Faq::query()->active()->ordered()->get(),
            'breadcrumbs' => [
                ['label' => 'Home', 'url' => route('home')],
                ['label' => 'FAQ', 'url' => route('faq')],
            ],
            'seo' => [
                'title' => 'FAQ | Working with a Ukrainian Studio from Europe',
                'description' => 'Answers about our stack, process, timelines, and how we work with European product teams.',
                'canonical' => '/faq',
            ],
        ]);
    }

    public function privacy(): View
    {
        return view('site.pages.privacy', [
            'seo' => [
                'title' => 'Privacy Policy | MEOWMATRIX',
                'description' => 'How MEOWMATRIX collects, uses, and protects personal data under GDPR principles.',
                'canonical' => '/privacy-policy',
            ],
        ]);
    }

    public function terms(): View
    {
        return view('site.pages.terms', [
            'seo' => [
                'title' => 'Terms of Service | MEOWMATRIX',
                'description' => 'Website terms for using MEOWMATRIX EU resources and communication channels.',
                'canonical' => '/terms-of-service',
            ],
        ]);
    }

    public function cookies(): View
    {
        return view('site.pages.cookies', [
            'seo' => [
                'title' => 'Cookie Policy | MEOWMATRIX',
                'description' => 'How MEOWMATRIX uses cookies and how you can manage preferences.',
                'canonical' => '/cookie-policy',
            ],
        ]);
    }
}
