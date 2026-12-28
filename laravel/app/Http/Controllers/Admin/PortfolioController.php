<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesCmsTranslations;
use App\Http\Controllers\Controller;
use App\Models\Portfolio;
use App\Support\CmsLocale;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    use HandlesCmsTranslations;

    public function index(): View
    {
        $items = Portfolio::query()->ordered()->paginate(30);

        return view('admin.portfolio.index', compact('items'));
    }

    public function create(): View
    {
        return view('admin.portfolio.form', [
            'item' => $this->prepareForForm(new Portfolio(['is_active' => true])),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        if (! CmsLocale::isBase()) {
            return $this->mustCreateInEnglish();
        }

        Portfolio::query()->create($this->validated($request));

        return redirect()->route('admin.portfolio.index')->with('status', $this->localeFlash('Case study created.'));
    }

    public function edit(Portfolio $portfolio): View
    {
        return view('admin.portfolio.form', ['item' => $this->prepareForForm($portfolio)]);
    }

    public function update(Request $request, Portfolio $portfolio): RedirectResponse
    {
        if (! CmsLocale::isBase()) {
            $portfolio->saveTranslation(CmsLocale::get(), $this->validatedTranslation($request));

            return redirect()->route('admin.portfolio.index')->with('status', $this->localeFlash('Case study updated.'));
        }

        $portfolio->update($this->validated($request, $portfolio));

        return redirect()->route('admin.portfolio.index')->with('status', $this->localeFlash('Case study updated.'));
    }

    public function destroy(Portfolio $portfolio): RedirectResponse
    {
        $portfolio->delete();

        return redirect()->route('admin.portfolio.index')->with('status', 'Case study deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    protected function validatedTranslation(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'content' => ['nullable', 'string'],
            'challenges' => ['nullable', 'string'],
            'solutions' => ['nullable', 'string'],
            'demo_label' => ['nullable', 'string', 'max:120'],
            'demo_disclaimer' => ['nullable', 'string'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string'],
            'client_name' => ['nullable', 'string', 'max:255'],
            'technologies' => ['nullable', 'string'],
        ]);

        $data['slug'] = $data['slug'] ?: Str::slug($data['title']);
        $data['technologies'] = array_values(array_filter(array_map('trim', explode(',', (string) ($data['technologies'] ?? '')))));
        $request->merge([
            'slug' => $data['slug'],
            'technologies' => $data['technologies'],
        ]);

        return $this->translationPayload($request, (new Portfolio)->translatableAttributes());
    }

    /**
     * @return array<string, mixed>
     */
    protected function validated(Request $request, ?Portfolio $item = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('portfolios', 'slug')->ignore($item?->id)],
            'description' => ['nullable', 'string'],
            'content' => ['nullable', 'string'],
            'category' => ['nullable', 'string', 'max:120'],
            'client_name' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', 'string', 'max:255'],
            'project_url' => ['nullable', 'url', 'max:255'],
            'technologies' => ['nullable', 'string'],
            'challenges' => ['nullable', 'string'],
            'solutions' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_featured' => ['nullable', 'boolean'],
            'is_demo' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'markets' => ['nullable', 'string', 'max:120'],
            'demo_label' => ['nullable', 'string', 'max:120'],
            'demo_disclaimer' => ['nullable', 'string'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string'],
        ]);

        $data['slug'] = $data['slug'] ?: Str::slug($data['title']);
        $data['is_active'] = $request->boolean('is_active');
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_demo'] = $request->boolean('is_demo');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['technologies'] = array_values(array_filter(array_map('trim', explode(',', (string) ($data['technologies'] ?? '')))));
        $markets = array_values(array_filter(array_map(
            static fn ($v) => strtolower(trim($v)),
            explode(',', (string) ($data['markets'] ?? ''))
        )));
        $data['markets'] = $markets === [] ? null : $markets;
        $data['seeded'] = false;

        return $data;
    }
}