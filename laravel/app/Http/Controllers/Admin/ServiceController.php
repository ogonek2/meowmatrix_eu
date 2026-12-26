<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesCmsTranslations;
use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Support\CmsLocale;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ServiceController extends Controller
{
    use HandlesCmsTranslations;

    public function index(): View
    {
        $services = Service::query()
            ->with('parent:id,title,slug')
            ->ordered()
            ->paginate(40);

        return view('admin.services.index', compact('services'));
    }

    public function create(): View
    {
        return view('admin.services.form', [
            'service' => $this->prepareForForm(new Service(['is_active' => true, 'listing_type' => 1, 'color' => '#0ea5e9'])),
            'parents' => Service::query()->roots()->ordered()->get(['id', 'title']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        if (! CmsLocale::isBase()) {
            return $this->mustCreateInEnglish();
        }

        $data = $this->validated($request);
        Service::query()->create($data);

        return redirect()->route('admin.services.index')->with('status', $this->localeFlash('Service created.'));
    }

    public function edit(Service $service): View
    {
        return view('admin.services.form', [
            'service' => $this->prepareForForm($service),
            'parents' => Service::query()->roots()->where('id', '!=', $service->id)->ordered()->get(['id', 'title']),
        ]);
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        if (! CmsLocale::isBase()) {
            $service->saveTranslation(CmsLocale::get(), $this->validatedTranslation($request));

            return redirect()->route('admin.services.index')->with('status', $this->localeFlash('Service updated.'));
        }

        $service->update($this->validated($request, $service));

        return redirect()->route('admin.services.index')->with('status', $this->localeFlash('Service updated.'));
    }

    public function destroy(Service $service): RedirectResponse
    {
        $service->delete();

        return redirect()->route('admin.services.index')->with('status', 'Service deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    protected function validatedTranslation(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'lead' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'content' => ['nullable', 'string'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string'],
        ]);

        $data['slug'] = $data['slug'] ?: Str::slug($data['title']);
        $request->merge(['slug' => $data['slug']]);

        return $this->translationPayload($request, (new Service)->translatableAttributes());
    }

    /**
     * @return array<string, mixed>
     */
    protected function validated(Request $request, ?Service $service = null): array
    {
        $data = $request->validate([
            'parent_id' => ['nullable', 'exists:services,id'],
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('services', 'slug')->ignore($service?->id)],
            'lead' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'content' => ['nullable', 'string'],
            'icon' => ['nullable', 'string', 'max:120'],
            'image' => ['nullable', 'string', 'max:255'],
            'color' => ['nullable', 'string', 'max:32'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
            'listing_type' => ['nullable', 'integer', 'in:1,2'],
            'technologies' => ['nullable', 'string'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string'],
        ]);

        $data['slug'] = $data['slug'] ?: Str::slug($data['title']);
        $data['is_active'] = $request->boolean('is_active');
        $data['listing_type'] = (int) ($data['listing_type'] ?? 1);
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['technologies'] = $this->csvToArray($data['technologies'] ?? null);
        $data['seeded'] = false;

        return $data;
    }

    /**
     * @return list<string>
     */
    protected function csvToArray(?string $value): array
    {
        if (! $value) {
            return [];
        }

        return array_values(array_filter(array_map('trim', explode(',', $value))));
    }
}