<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\TeamMember;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TeamController extends Controller
{
    public function index(): View
    {
        return view('site.team.index', [
            'items' => TeamMember::query()->active()->ordered()->get(),
            'seo' => [
                'title' => 'Team | MEOWMATRIX',
                'description' => 'Meet the MEOWMATRIX team — designers, engineers, and strategists working with European product teams.',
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

        return view('site.team.show', [
            'member' => $member,
            'seo' => [
                'title' => $member->name.' — '.$member->role.' | MEOWMATRIX',
                'description' => Str::limit(trim(strip_tags((string) ($member->short_bio ?: $member->bio))), 160),
                'canonical' => '/team/'.$member->slug,
            ],
        ]);
    }
}
