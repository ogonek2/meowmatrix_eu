<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\Portfolio;
use App\Models\Service;
use App\Models\TeamMember;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $urls = [
            ['loc' => site_url('/'), 'priority' => '1.0'],
            ['loc' => site_url('/services'), 'priority' => '0.9'],
            ['loc' => site_url('/cases'), 'priority' => '0.8'],
            ['loc' => site_url('/blog'), 'priority' => '0.8'],
            ['loc' => site_url('/team'), 'priority' => '0.7'],
            ['loc' => site_url('/how-we-work'), 'priority' => '0.7'],
            ['loc' => site_url('/brief'), 'priority' => '0.7'],
            ['loc' => site_url('/faq'), 'priority' => '0.6'],
            ['loc' => site_url('/privacy-policy'), 'priority' => '0.3'],
            ['loc' => site_url('/terms-of-service'), 'priority' => '0.3'],
            ['loc' => site_url('/cookie-policy'), 'priority' => '0.3'],
        ];

        foreach (Service::query()->active()->roots()->ordered()->with('children')->get() as $service) {
            $urls[] = [
                'loc' => site_url('/services/'.$service->slug),
                'lastmod' => optional($service->updated_at)->toAtomString(),
                'priority' => '0.8',
            ];
            foreach ($service->children as $child) {
                if (! $child->is_active) {
                    continue;
                }
                $urls[] = [
                    'loc' => site_url('/services/'.$service->slug.'/'.$child->slug),
                    'lastmod' => optional($child->updated_at)->toAtomString(),
                    'priority' => '0.7',
                ];
            }
        }

        foreach (Portfolio::query()->active()->forMarket()->ordered()->get() as $case) {
            $urls[] = [
                'loc' => site_url('/cases/'.$case->slug),
                'lastmod' => optional($case->updated_at)->toAtomString(),
                'priority' => '0.7',
            ];
        }

        foreach (BlogPost::query()->published()->forMarket()->ordered()->get() as $post) {
            $urls[] = [
                'loc' => site_url('/blog/'.$post->slug),
                'lastmod' => optional($post->updated_at)->toAtomString(),
                'priority' => '0.6',
            ];
        }

        foreach (TeamMember::query()->active()->where('show_on_detail_page', true)->ordered()->get() as $member) {
            $urls[] = [
                'loc' => site_url('/team/'.$member->slug),
                'lastmod' => optional($member->updated_at)->toAtomString(),
                'priority' => '0.5',
            ];
        }

        $xml = view('site.sitemap', compact('urls'))->render();

        return response($xml, 200)->header('Content-Type', 'application/xml');
    }
}
