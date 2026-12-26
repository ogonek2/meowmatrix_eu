<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\Faq;
use App\Models\Portfolio;
use App\Models\Service;
use App\Support\LocalizesContent;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BlogController extends Controller
{
    use LocalizesContent;

    public function index(Request $request): View
    {
        $categorySlug = $request->query('category');
        $query = BlogPost::query()->published()->forMarket()->ordered()->with(['category', 'tags']);

        if (is_string($categorySlug) && $categorySlug !== '') {
            $query->whereHas('category', fn ($q) => $q->where('slug', $categorySlug));
        }

        $posts = $query->paginate(12)->withQueryString();
        $this->localizeCollection($posts->getCollection());
        $categories = BlogCategory::query()->active()->ordered()->withCount(['posts' => fn ($q) => $q->published()])->get();

        $canonicalQuery = [];
        if (is_string($categorySlug) && $categorySlug !== '') {
            $canonicalQuery['category'] = $categorySlug;
        }
        if ($posts->currentPage() > 1) {
            $canonicalQuery['page'] = $posts->currentPage();
        }
        $canonical = '/blog'.($canonicalQuery !== [] ? '?'.http_build_query($canonicalQuery) : '');

        $title = __('Web Development Blog for European Teams | MEOWMATRIX');
        if ($posts->currentPage() > 1) {
            $title = __('Blog — page :page | MEOWMATRIX', ['page' => $posts->currentPage()]);
        }

        return view('site.blog.index', [
            'posts' => $posts,
            'categories' => $categories,
            'activeCategory' => $categorySlug,
            'breadcrumbs' => [
                ['label' => __('Home'), 'url' => locale_route('home')],
                ['label' => __('Blog'), 'url' => locale_route('blog.index')],
            ],
            'seo' => [
                'title' => $title,
                'description' => __('Practical guides on UX, conversion, technical SEO, architecture and full-stack delivery for European product teams.'),
                'canonical' => $canonical,
                'rel_prev' => $posts->previousPageUrl(),
                'rel_next' => $posts->nextPageUrl(),
            ],
        ]);
    }

    public function show(string $slug): View
    {
        $post = BlogPost::query()
            ->published()
            ->forMarket()
            ->where('slug', $slug)
            ->with(['category', 'tags'])
            ->firstOrFail();
        $this->localizeModel($post);

        $relatedPosts = $this->localizeCollection(BlogPost::query()
            ->published()
            ->forMarket()
            ->where('id', '!=', $post->id)
            ->when($post->blog_category_id, fn ($q) => $q->where('blog_category_id', $post->blog_category_id))
            ->ordered()
            ->limit(3)
            ->get());

        $relatedServices = $this->localizeCollection(Service::query()->active()->roots()->inMainList()->ordered()->limit(4)->get());
        $relatedCases = $this->localizeCollection(Portfolio::query()->active()->forMarket()->ordered()->limit(3)->get());
        $faqs = $this->localizeCollection(Faq::query()->active()->ordered()->limit(4)->get());

        $description = $post->meta_description
            ?: Str::limit(trim(strip_tags((string) ($post->excerpt ?: $post->content))), 160);

        return view('site.blog.show', [
            'post' => $post,
            'relatedPosts' => $relatedPosts,
            'relatedServices' => $relatedServices,
            'relatedCases' => $relatedCases,
            'faqs' => $faqs,
            'breadcrumbs' => [
                ['label' => __('Home'), 'url' => locale_route('home')],
                ['label' => __('Blog'), 'url' => locale_route('blog.index')],
                ['label' => $post->category?->name ?? __('Article'), 'url' => $post->category ? locale_route('blog.index', ['category' => $post->category->slug]) : null],
                ['label' => $post->title, 'url' => locale_route('blog.show', $post->slug)],
            ],
            'seo' => [
                'title' => $post->meta_title ?: ($post->title.' | MEOWMATRIX Blog'),
                'description' => $description,
                'canonical' => '/blog/'.$post->slug,
                'og_type' => 'article',
                'og_image' => $post->ogImageUrl(),
                'og_image_alt' => $post->title,
            ],
        ]);
    }
}
