<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Support\LocalizesContent;
use Illuminate\View\View;

class PageController extends Controller
{
    use LocalizesContent;

    public function howWeWork(): View
    {
        return view('site.pages.how-we-work', [
            'seo' => [
                'title' => __('How We Work | Discovery, Scope, Delivery'),
                'description' => __('See how MEOWMATRIX plans, designs, and develops digital products: discovery, architecture, implementation, QA, launch, and growth support.'),
                'canonical' => '/how-we-work',
            ],
        ]);
    }

    public function faq(): View
    {
        return view('site.pages.faq', [
            'faqs' => $this->localizeCollection(Faq::query()->active()->ordered()->get()),
            'breadcrumbs' => [
                ['label' => __('Home'), 'url' => locale_route('home')],
                ['label' => __('FAQ'), 'url' => locale_route('faq')],
            ],
            'seo' => [
                'title' => __('FAQ | Working with a Ukrainian Studio from Europe'),
                'description' => __('Answers about our stack, process, timelines, and how we work with European product teams.'),
                'canonical' => '/faq',
            ],
        ]);
    }

    public function privacy(): View
    {
        return view('site.pages.privacy', [
            'seo' => [
                'title' => __('Privacy Policy | MEOWMATRIX'),
                'description' => __('How MEOWMATRIX collects, uses, and protects personal data under GDPR principles.'),
                'canonical' => '/privacy-policy',
            ],
        ]);
    }

    public function terms(): View
    {
        return view('site.pages.terms', [
            'seo' => [
                'title' => __('Terms of Service | MEOWMATRIX'),
                'description' => __('Website terms for using MEOWMATRIX EU resources and communication channels.'),
                'canonical' => '/terms-of-service',
            ],
        ]);
    }

    public function cookies(): View
    {
        return view('site.pages.cookies', [
            'seo' => [
                'title' => __('Cookie Policy | MEOWMATRIX'),
                'description' => __('How MEOWMATRIX uses cookies and how you can manage preferences.'),
                'canonical' => '/cookie-policy',
            ],
        ]);
    }
}
