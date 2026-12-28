<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\Portfolio;
use App\Models\Service;
use App\Models\TeamMember;
use App\Support\Locale;
use App\Support\Market;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $market = Market::code();
        $urls = [];

        $logicalPages = [
            ['path' => '/', 'priority' => '1.0'],
            ['path' => '/services', 'priority' => '0.9'],
            ['path' => '/cases', 'priority' => '0.8'],
            ['path' => '/blog', 'priority' => '0.8'],
            ['path' => '/team', 'priority' => '0.7'],
            ['path' => '/how-we-work', 'priority' => '0.7'],
            ['path' => '/brief', 'priority' => '0.7'],
            ['path' => '/faq', 'priority' => '0.6'],
            ['path' => '/privacy-policy', 'priority' => '0.3'],
            ['path' => '/terms-of-service', 'priority' => '0.3'],
            ['path' => '/cookie-policy', 'priority' => '0.3'],
        ];

        // Only list locales this market host owns for SEO. Visitors can still
        // switch language on every host; non-canonical language URLs stay live
        // but are omitted here so GSC does not see cross-host duplicates.
        $sitemapLocales = array_values(array_filter(
            Locale::codes(),
            fn (string $locale): bool => Locale::isCanonicalMarketForLocale($locale, $market)
        ));

        foreach ($logicalPages as $page) {
            foreach ($sitemapLocales as $locale) {
                $urls[] = [
                    'loc' => Locale::urlFor($page['path'], $locale, $market),
                    'priority' => $page['priority'],
                ];
            }
        }

        foreach (Service::query()->active()->roots()->ordered()->with('children')->get() as $service) {
            foreach ($sitemapLocales as $locale) {
                $urls[] = [
                    'loc' => Locale::urlFor('/services/'.$service->slug, $locale, $market),
                    'lastmod' => optional($service->updated_at)->toAtomString(),
                    'priority' => '0.8',
                ];
            }
            foreach ($service->children as $child) {
                if (! $child->is_active) {
                    continue;
                }
                foreach ($sitemapLocales as $locale) {
                    $urls[] = [
                        'loc' => Locale::urlFor('/services/'.$service->slug.'/'.$child->slug, $locale, $market),
                        'lastmod' => optional($child->updated_at)->toAtomString(),
                        'priority' => '0.7',
                    ];
                }
            }
        }

        foreach (Portfolio::query()->active()->forMarket()->ordered()->get() as $case) {
            foreach ($sitemapLocales as $locale) {
                $urls[] = [
                    'loc' => Locale::urlFor('/cases/'.$case->slug, $locale, $market),
                    'lastmod' => optional($case->updated_at)->toAtomString(),
                    'priority' => '0.7',
                ];
            }
        }

        foreach (BlogPost::query()->published()->forMarket()->ordered()->get() as $post) {
            foreach ($sitemapLocales as $locale) {
                $urls[] = [
                    'loc' => Locale::urlFor('/blog/'.$post->slug, $locale, $market),
                    'lastmod' => optional($post->updated_at)->toAtomString(),
                    'priority' => '0.6',
                ];
            }
        }

        foreach (TeamMember::query()->active()->where('show_on_detail_page', true)->ordered()->get() as $member) {
            foreach ($sitemapLocales as $locale) {
                $urls[] = [
                    'loc' => Locale::urlFor('/team/'.$member->slug, $locale, $market),
                    'lastmod' => optional($member->updated_at)->toAtomString(),
                    'priority' => '0.5',
                ];
            }
        }

        $xml = view('site.sitemap', compact('urls'))->render();

        return response($xml, 200)->header('Content-Type', 'application/xml');
    }
}
