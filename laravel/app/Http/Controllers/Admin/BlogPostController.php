<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesCmsTranslations;
use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\BlogTag;
use App\Support\CmsLocale;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BlogPostController extends Controller
{
    use HandlesCmsTranslations;

    public function index(): View
    {
        $items = BlogPost::query()->with('category')->orderByDesc('published_at')->paginate(40);

        return view('admin.blog.index', compact('items'));
    }

    public function create(): View
    {
        return view('admin.blog.form', [
            'item' => $this->prepareForForm(new BlogPost(['is_active' => true, 'published_at' => now()])),
            'categories' => BlogCategory::query()->ordered()->get(),
            'tags' => BlogTag::query()->orderBy('name')->get(),
            'selectedTags' => [],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        if (! CmsLocale::isBase()) {
            return $this->mustCreateInEnglish();
        }

        $data = $this->validated($request);
        $tagIds = $data['tag_ids'] ?? [];
        unset($data['tag_ids']);

        $post = BlogPost::query()->create($data);
        $post->tags()->sync($tagIds);

        return redirect()->route('admin.blog.index')->with('status', $this->localeFlash('Post created.'));
    }

    public function edit(BlogPost $blog): View
    {
        return view('admin.blog.form', [
            'item' => $this->prepareForForm($blog),
            'categories' => BlogCategory::query()->ordered()->get(),
            'tags' => BlogTag::query()->orderBy('name')->get(),
            'selectedTags' => $blog->tags()->pluck('blog_tags.id')->all(),
        ]);
    }

    public function update(Request $request, BlogPost $blog): RedirectResponse
    {
        if (! CmsLocale::isBase()) {
            $blog->saveTranslation(CmsLocale::get(), $this->validatedTranslation($request));

            return redirect()->route('admin.blog.index')->with('status', $this->localeFlash('Post updated.'));
        }

        $data = $this->validated($request, $blog);
        $tagIds = $data['tag_ids'] ?? [];
        unset($data['tag_ids']);

        $blog->update($data);
        $blog->tags()->sync($tagIds);

        return redirect()->route('admin.blog.index')->with('status', $this->localeFlash('Post updated.'));
    }

    public function destroy(BlogPost $blog): RedirectResponse
    {
        $blog->delete();

        return redirect()->route('admin.blog.index')->with('status', 'Post deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    protected function validatedTranslation(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'excerpt' => ['nullable', 'string'],
            'content' => ['nullable', 'string'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'meta_keywords' => ['nullable', 'string', 'max:500'],
        ]);

        $data['slug'] = $data['slug'] ?: Str::slug($data['title']);
        $request->merge(['slug' => $data['slug']]);

        return $this->translationPayload($request, (new BlogPost)->translatableAttributes());
    }

    /**
     * @return array<string, mixed>
     */
    protected function validated(Request $request, ?BlogPost $existing = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:blog_posts,slug,'.($existing?->id ?? 'NULL')],
            'blog_category_id' => ['nullable', 'exists:blog_categories,id'],
            'excerpt' => ['nullable', 'string'],
            'content' => ['nullable', 'string'],
            'author' => ['nullable', 'string', 'max:120'],
            'image' => ['nullable', 'string', 'max:500'],
            'og_image' => ['nullable', 'string', 'max:500'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'meta_keywords' => ['nullable', 'string', 'max:500'],
            'published_at' => ['nullable', 'date'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'markets' => ['nullable', 'string', 'max:120'],
            'tag_ids' => ['nullable', 'array'],
            'tag_ids.*' => ['integer', 'exists:blog_tags,id'],
        ]);

        $data['slug'] = $data['slug'] ?: Str::slug($data['title']);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $markets = array_values(array_filter(array_map(
            static fn ($v) => strtolower(trim($v)),
            explode(',', (string) ($data['markets'] ?? ''))
        )));
        $data['markets'] = $markets === [] ? null : $markets;
        $data['seeded'] = false;
        $data['tag_ids'] = $data['tag_ids'] ?? [];

        return $data;
    }
}