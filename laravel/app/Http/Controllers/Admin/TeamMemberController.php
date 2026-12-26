<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TeamMember;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TeamMemberController extends Controller
{
    public function index(): View
    {
        $items = TeamMember::query()->ordered()->paginate(30);

        return view('admin.team.index', compact('items'));
    }

    public function create(): View
    {
        return view('admin.team.form', [
            'item' => new TeamMember(['is_active' => true, 'show_on_detail_page' => true, 'color' => '#0ea5e9']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        TeamMember::query()->create($this->validated($request));

        return redirect()->route('admin.team.index')->with('status', 'Team member created.');
    }

    public function edit(TeamMember $team): View
    {
        return view('admin.team.form', ['item' => $team]);
    }

    public function update(Request $request, TeamMember $team): RedirectResponse
    {
        $team->update($this->validated($request, $team));

        return redirect()->route('admin.team.index')->with('status', 'Team member updated.');
    }

    public function destroy(TeamMember $team): RedirectResponse
    {
        $team->delete();

        return redirect()->route('admin.team.index')->with('status', 'Team member deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    protected function validated(Request $request, ?TeamMember $item = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('team_members', 'slug')->ignore($item?->id)],
            'role' => ['required', 'string', 'max:255'],
            'short_bio' => ['nullable', 'string'],
            'bio' => ['nullable', 'string'],
            'photo' => ['nullable', 'string', 'max:255'],
            'technologies' => ['nullable', 'string'],
            'color' => ['nullable', 'string', 'max:32'],
            'experience_years' => ['nullable', 'integer', 'min:0', 'max:60'],
            'seniority_level' => ['nullable', 'string', 'max:60'],
            'location' => ['nullable', 'string', 'max:255'],
            'linkedin_url' => ['nullable', 'url', 'max:255'],
            'github_url' => ['nullable', 'url', 'max:255'],
            'portfolio_url' => ['nullable', 'url', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
            'show_on_detail_page' => ['nullable', 'boolean'],
        ]);

        $data['slug'] = $data['slug'] ?: Str::slug($data['name']);
        $data['is_active'] = $request->boolean('is_active');
        $data['show_on_detail_page'] = $request->boolean('show_on_detail_page');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['technologies'] = array_values(array_filter(array_map('trim', explode(',', (string) ($data['technologies'] ?? '')))));
        $data['seeded'] = false;

        return $data;
    }
}
