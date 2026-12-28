<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class BlogPost extends Model
{
    use HasTranslations;

    /**
     * @var list<string>
     */
    protected array $translatable = [
        'title',
        'slug',
        'excerpt',
        'content',
        'meta_title',
        'meta_description',
        'meta_keywords',
    ];

    protected $fillable = [
        'source_key',
        'blog_category_id',
        'title',
        'slug',
        'excerpt',
        'content',
        'author',
        'image',
        'og_image',
        'is_featured',
        'markets',
        'is_active',
        'sort_order',
        'published_at',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'seeded',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'seeded' => 'boolean',
            'published_at' => 'datetime',
            'markets' => 'array',
        ];
    }

    public function scopeForMarket($query, ?string $code = null)
    {
        return \App\Support\Market::scopeForCurrentMarket($query);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(BlogCategory::class, 'blog_category_id');
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(BlogTag::class, 'blog_post_tag');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopePublished($query)
    {
        return $query->active()
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function scopeOrdered($query)
    {
        return $query->orderByDesc('published_at')->orderBy('sort_order')->orderBy('title');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function imageUrl(): ?string
    {
        return media_public_url($this->image);
    }

    public function ogImageUrl(): ?string
    {
        return media_public_url($this->og_image) ?: $this->imageUrl();
    }
}
