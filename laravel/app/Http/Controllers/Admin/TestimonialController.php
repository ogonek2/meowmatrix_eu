<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesCmsTranslations;
use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use App\Support\CmsLocale;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    use HandlesCmsTranslations;

    public function index(): View
    {
        $items = Testimonial::query()->ordered()->paginate(30);

        return view('admin.testimonials.index', compact('items'));
    }

    public function create(): View
    {
        return view('admin.testimonials.form', [
            'item' => $this->prepareForForm(new Testimonial(['is_active' => true, 'rating' => 5])),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        if (! CmsLocale::isBase()) {
            return $this->mustCreateInEnglish();
        }

        Testimonial::query()->create($this->validated($request));

        return redirect()->route('admin.testimonials.index')->with('status', $this->localeFlash('Testimonial created.'));
    }

    public function edit(Testimonial $testimonial): View
    {
        return view('admin.testimonials.form', ['item' => $this->prepareForForm($testimonial)]);
    }

    public function update(Request $request, Testimonial $testimonial): RedirectResponse
    {
        if (! CmsLocale::isBase()) {
            $testimonial->saveTranslation(CmsLocale::get(), $this->validatedTranslation($request));

            return redirect()->route('admin.testimonials.index')->with('status', $this->localeFlash('Testimonial updated.'));
        }

        $testimonial->update($this->validated($request));

        return redirect()->route('admin.testimonials.index')->with('status', $this->localeFlash('Testimonial updated.'));
    }

    public function destroy(Testimonial $testimonial): RedirectResponse
    {
        $testimonial->delete();

        return redirect()->route('admin.testimonials.index')->with('status', 'Testimonial deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    protected function validatedTranslation(Request $request): array
    {
        $request->validate([
            'client_name' => ['required', 'string', 'max:255'],
            'client_position' => ['nullable', 'string', 'max:255'],
            'client_company' => ['nullable', 'string', 'max:255'],
            'content' => ['required', 'string'],
        ]);

        return $this->translationPayload($request, (new Testimonial)->translatableAttributes());
    }

    /**
     * @return array<string, mixed>
     */
    protected function validated(Request $request): array
    {
        $data = $request->validate([
            'client_name' => ['required', 'string', 'max:255'],
            'client_position' => ['nullable', 'string', 'max:255'],
            'client_company' => ['nullable', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'rating' => ['nullable', 'integer', 'min:1', 'max:5'],
            'avatar' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['rating'] = (int) ($data['rating'] ?? 5);
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['seeded'] = false;

        return $data;
    }
}