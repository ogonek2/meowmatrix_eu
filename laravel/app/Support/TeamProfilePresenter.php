<?php

namespace App\Support;

use App\Models\TeamMember;
use Illuminate\Support\Str;

class TeamProfilePresenter
{
    /**
     * @var array<string, array<string, array<string, mixed>>>
     */
    protected static array $fallbacks = [];

    /**
     * Resolved public profile fields for EU pages (CMS first, bundled English fallbacks second).
     *
     * @return array{
     *     introduction: ?string,
     *     bio_html: ?string,
     *     technologies: list<string>,
     *     experience_years: ?int,
     *     seniority_level: ?string,
     *     location: ?string,
     *     work_format: ?string,
     *     english_level: ?string,
     *     timezone: ?string,
     *     socials: list<array{label: string, url: string}>,
     *     photo_focus: array{x: float|int, y: float|int, zoom: float|int},
     *     seo_description: string,
     *     has_rich_content: bool
     * }
     */
    public static function present(TeamMember $member): array
    {
        $fallback = self::fallbackFor($member->slug);

        $introduction = self::resolveIntroduction($member, $fallback);
        $bioHtml = self::resolveBioHtml($member, $fallback);
        $technologies = self::resolveTechnologies($member, $fallback);

        $experienceYears = $member->experience_years !== null
            ? (int) $member->experience_years
            : (isset($fallback['experience_years']) ? (int) $fallback['experience_years'] : null);

        $seniority = filled($member->seniority_level)
            ? (string) $member->seniority_level
            : (isset($fallback['seniority_level']) ? (string) $fallback['seniority_level'] : null);

        $location = filled($member->location)
            ? (string) $member->location
            : (isset($fallback['location']) ? (string) $fallback['location'] : null);

        $workFormat = isset($fallback['work_format']) ? (string) $fallback['work_format'] : null;
        $englishLevel = isset($fallback['english_level']) ? (string) $fallback['english_level'] : null;
        $timezone = isset($fallback['timezone']) ? (string) $fallback['timezone'] : null;

        $socials = self::resolveSocials($member, $fallback);
        $photoFocus = self::resolvePhotoFocus($fallback);

        $seoSource = $introduction
            ?: (filled($bioHtml) ? trim(strip_tags($bioHtml)) : null)
            ?: ($member->name.' — '.$member->role.' | MEOWMATRIX');

        return [
            'introduction' => $introduction,
            'bio_html' => $bioHtml,
            'technologies' => $technologies,
            'experience_years' => $experienceYears,
            'seniority_level' => $seniority,
            'location' => $location,
            'work_format' => $workFormat,
            'english_level' => $englishLevel,
            'timezone' => $timezone,
            'socials' => $socials,
            'photo_focus' => $photoFocus,
            'seo_description' => Str::limit($seoSource, 160),
            'has_rich_content' => filled($introduction) || filled($bioHtml) || $technologies !== []
                || $experienceYears !== null || filled($seniority) || filled($workFormat)
                || filled($englishLevel) || filled($timezone) || $socials !== [],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function fallbackFor(string $slug): array
    {
        $all = self::fallbacks();

        return $all[$slug] ?? [];
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    public static function fallbacks(): array
    {
        $locale = Locale::code();
        if (! isset(self::$fallbacks[$locale])) {
            /** @var array<string, array<string, mixed>> $data */
            $data = require resource_path('data/team-profile-fallbacks.php');
            $localized = resource_path('data/team-profile-fallbacks-'.$locale.'.php');
            if ($locale !== Locale::EN && is_file($localized)) {
                /** @var array<string, array<string, mixed>> $extra */
                $extra = require $localized;
                foreach ($extra as $slug => $fields) {
                    $data[$slug] = array_merge($data[$slug] ?? [], $fields);
                }
            }
            self::$fallbacks[$locale] = $data;
        }

        return self::$fallbacks[$locale];
    }

    /**
     * Exact generated EU placeholders like "Name — Role at MEOWMATRIX."
     */
    public static function isGeneratedPlaceholder(?string $shortBio, string $name, string $role): bool
    {
        $value = trim((string) $shortBio);
        if ($value === '') {
            return true;
        }

        $expected = [
            $name.' — '.$role.' at MEOWMATRIX.',
            $name.' — '.$role.' w MEOWMATRIX.',
            $name.' — '.$role.' bij MEOWMATRIX.',
            $name.' — '.$role.' på MEOWMATRIX.',
        ];

        return in_array($value, $expected, true);
    }

    /**
     * @param  array<string, mixed>  $fallback
     */
    protected static function resolveIntroduction(TeamMember $member, array $fallback): ?string
    {
        if (! self::isGeneratedPlaceholder($member->short_bio, $member->name, $member->role)) {
            return trim((string) $member->short_bio) ?: null;
        }

        $intro = isset($fallback['introduction']) ? trim((string) $fallback['introduction']) : '';

        return $intro !== '' ? $intro : null;
    }

    /**
     * @param  array<string, mixed>  $fallback
     */
    protected static function resolveBioHtml(TeamMember $member, array $fallback): ?string
    {
        $cmsBio = trim(strip_tags((string) $member->bio));
        if ($cmsBio !== '') {
            return (string) $member->bio;
        }

        $html = isset($fallback['bio_html']) ? trim((string) $fallback['bio_html']) : '';

        return $html !== '' ? $html : null;
    }

    /**
     * @param  array<string, mixed>  $fallback
     * @return list<string>
     */
    protected static function resolveTechnologies(TeamMember $member, array $fallback): array
    {
        /** @var list<string> $fallbackTech */
        $fallbackTech = array_values(array_filter(
            array_map(
                static fn ($tech) => is_string($tech) ? trim($tech) : '',
                $fallback['technologies'] ?? []
            )
        ));

        /** @var list<string> $cmsTech */
        $cmsTech = array_values(array_filter(
            array_map(
                static fn ($tech) => is_string($tech) ? trim($tech) : '',
                $member->technologies ?? []
            )
        ));

        if ($fallbackTech === []) {
            return $cmsTech;
        }

        if ($cmsTech === []) {
            return $fallbackTech;
        }

        $cmsNorm = array_map(static fn ($t) => Str::lower($t), $cmsTech);
        $subsetNorm = array_map(
            static fn ($t) => Str::lower($t),
            array_slice($fallbackTech, 0, count($cmsTech))
        );

        // EU currently stores the first N skills of the original public list — expand to full set.
        if ($cmsNorm === $subsetNorm && count($cmsTech) < count($fallbackTech)) {
            return $fallbackTech;
        }

        return $cmsTech;
    }

    /**
     * @param  array<string, mixed>  $fallback
     * @return list<array{label: string, url: string}>
     */
    protected static function resolveSocials(TeamMember $member, array $fallback): array
    {
        $items = [
            ['label' => 'LinkedIn', 'url' => $member->linkedin_url],
            ['label' => 'GitHub', 'url' => $member->github_url],
            ['label' => 'Portfolio', 'url' => $member->portfolio_url],
            ['label' => 'Instagram', 'url' => $fallback['instagram_url'] ?? null],
        ];

        return collect($items)
            ->filter(fn ($item) => filled($item['url']))
            ->map(fn ($item) => ['label' => $item['label'], 'url' => (string) $item['url']])
            ->values()
            ->all();
    }

    /**
     * @param  array<string, mixed>  $fallback
     * @return array{x: float|int, y: float|int, zoom: float|int}
     */
    protected static function resolvePhotoFocus(array $fallback): array
    {
        $focus = $fallback['photo_focus'] ?? [];

        return [
            'x' => $focus['x'] ?? 50,
            'y' => $focus['y'] ?? 16,
            'zoom' => $focus['zoom'] ?? 1.08,
        ];
    }
}
