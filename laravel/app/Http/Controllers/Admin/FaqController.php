<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesCmsTranslations;
use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Support\CmsLocale;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FaqController extends Controller
{
    use HandlesCmsTranslations;

    public function index(): View
    {
        $items = Faq::query()->ordered()->paginate(40);

        return view('admin.faq.index', compact('items'));
    }

    public function create(): View
    {
        return view('admin.faq.form', [
            'item' => $this->prepareForForm(new Faq(['is_active' => true])),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        if (! CmsLocale::isBase()) {
            return $this->mustCreateInEnglish();
        }

        Faq::query()->create($this->validated($request));

        return redirect()->route('admin.faq.index')->with('status', $this->localeFlash('FAQ created.'));
    }

    public function edit(Faq $faq): View
    {
        return view('admin.faq.form', ['item' => $this->prepareForForm($faq)]);
    }

    public function update(Request $request, Faq $faq): RedirectResponse
    {
        if (! CmsLocale::isBase()) {
            $faq->saveTranslation(CmsLocale::get(), $this->validatedTranslation($request));

            return redirect()->route('admin.faq.index')->with('status', $this->localeFlash('FAQ updated.'));
        }

        $faq->update($this->validated($request));

        return redirect()->route('admin.faq.index')->with('status', $this->localeFlash('FAQ updated.'));
    }

    public function destroy(Faq $faq): RedirectResponse
    {
        $faq->delete();

        return redirect()->route('admin.faq.index')->with('status', 'FAQ deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    protected function validatedTranslation(Request $request): array
    {
        $request->validate([
            'question' => ['required', 'string', 'max:500'],
            'answer' => ['required', 'string'],
        ]);

        return $this->translationPayload($request, (new Faq)->translatableAttributes());
    }

    /**
     * @return array<string, mixed>
     */
    protected function validated(Request $request): array
    {
        $data = $request->validate([
            'question' => ['required', 'string', 'max:500'],
            'answer' => ['required', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['seeded'] = false;

        return $data;
    }
}