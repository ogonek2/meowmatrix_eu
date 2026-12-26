<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Portfolio;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function index(): View
    {
        return view('site.portfolio.index', [
            'items' => Portfolio::query()->active()->ordered()->paginate(12),
            'seo' => [
                'title' => 'Case Studies & Portfolio | MEOWMATRIX',
                'description' => 'Selected product and e-commerce case studies delivered by MEOWMATRIX for teams across Europe and beyond.',
                'canonical' => '/cases',
            ],
        ]);
    }

    public function show(string $slug): View
    {
        $item = Portfolio::query()->active()->where('slug', $slug)->firstOrFail();

        return view('site.portfolio.show', [
            'item' => $item,
            'related' => Portfolio::query()
                ->active()
                ->where('id', '!=', $item->id)
                ->ordered()
                ->limit(3)
                ->get(),
            'seo' => [
                'title' => $item->meta_title ?: ($item->title.' | Case Study'),
                'description' => $item->meta_description
                    ?: Str::limit(trim(strip_tags((string) $item->description)), 160),
                'canonical' => '/cases/'.$item->slug,
            ],
        ]);
    }
}
