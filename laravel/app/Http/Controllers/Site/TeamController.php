<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Portfolio;
use App\Models\TeamMember;
use App\Support\LocalizesContent;
use App\Support\TeamProfilePresenter;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TeamController extends Controller
{
    use LocalizesContent;

    public function index(): View
    {
        return view('site.team.index', [
            'items' => $this->localizeCollection(TeamMember::query()->active()->ordered()->get()),
            'seo' => [
                'title' => __('Team | MEOWMATRIX'),
                'description' => __('Meet the MEOWMATRIX team — designers, engineers, and strategists working with European product teams.'),
                'canonical' => '/team',
            ],
        ]);
    }

    public function show(string $slug): View
    {
        $member = TeamMember::query()
            ->active()
            ->where('show_on_detail_page', true)
            ->where('slug', $slug)
            ->firstOrFail();

        $this->localizeModel($member);

        $profile = TeamProfilePresenter::present($member);

        $peers = $this->localizeCollection(TeamMember::query()
            ->active()
            ->where('show_on_detail_page', true)
            ->ordered()
            ->get());

        $index = $peers->search(fn (TeamMember $peer) => $peer->id === $member->id);
        $previous = $index === false ? null : $peers->get($index === 0 ? $peers->count() - 1 : $index - 1);
        $next = $index === false ? null : $peers->get(($index + 1) % $peers->count());

        return view('site.team.show', [
            'member' => $member,
            'profile' => $profile,
            'peers' => $peers,
            'previous' => $previous?->id === $member->id ? null : $previous,
            'next' => $next?->id === $member->id ? null : $next,
            'relatedCases' => $this->localizeCollection($this->relatedCases($profile['technologies'])),
            'accent' => team_safe_accent($member->color ?? null),
            'accentInk' => team_accent_ink(team_safe_accent($member->color ?? null)),
            'breadcrumbs' => [
                ['label' => __('Home'), 'url' => locale_route('home')],
                ['label' => __('Team'), 'url' => locale_route('team.index')],
                ['label' => $member->name, 'url' => locale_route('team.show', $member->slug)],
            ],
            'seo' => [
                'title' => $member->name.' — '.$member->role.' | MEOWMATRIX',
                'description' => $profile['seo_description'],
                'canonical' => '/team/'.$member->slug,
                'og_type' => 'profile',
                'og_image' => $member->photoUrl(),
                'og_image_alt' => $member->name,
            ],
        ]);
    }

    /**
     * Cases that share technologies with the teammate — only when both sides have real tech data.
     *
     * @param  list<string>  $technologies
     * @return Collection<int, Portfolio>
     */
    protected function relatedCases(array $technologies): Collection
    {
        $memberTech = collect($technologies)
            ->filter(fn ($tech) => is_string($tech) && $tech !== '')
            ->map(fn ($tech) => Str::lower(trim($tech)))
            ->unique()
            ->values();

        if ($memberTech->isEmpty()) {
            return collect();
        }

        return Portfolio::query()
            ->active()
            ->ordered()
            ->get()
            ->map(function (Portfolio $case) use ($memberTech) {
                $caseTech = collect($case->technologies ?? [])
                    ->filter(fn ($tech) => is_string($tech) && $tech !== '')
                    ->map(fn ($tech) => Str::lower(trim($tech)));

                $overlap = $caseTech->intersect($memberTech)->count();

                return [$case, $overlap];
            })
            ->filter(fn (array $pair) => $pair[1] > 0)
            ->sortByDesc(fn (array $pair) => $pair[1])
            ->take(3)
            ->map(fn (array $pair) => $pair[0])
            ->values();
    }
}
