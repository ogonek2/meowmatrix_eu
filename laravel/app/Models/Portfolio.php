<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;

class Portfolio extends Model
{
    use HasTranslations;

    /**
     * @var list<string>
     */
    protected array $translatable = [
        'title',
        'slug',
        'description',
        'content',
        'client_name',
        'technologies',
        'challenges',
        'solutions',
        'demo_label',
        'demo_disclaimer',
        'meta_title',
        'meta_description',
    ];

    protected $fillable = [
        'source_key',
        'title',
        'slug',
        'description',
        'content',
        'image',
        'video',
        'gallery',
        'category',
        'client_name',
        'project_duration',
        'team_size',
        'challenges',
        'solutions',
        'results',
        'technologies',
        'project_url',
        'github_url',
        'sort_order',
        'is_featured',
        'is_demo',
        'markets',
        'demo_label',
        'demo_disclaimer',
        'is_active',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'og_title',
        'og_description',
        'og_image',
        'seeded',
    ];

    protected function casts(): array
    {
        return [
            'technologies' => 'array',
            'gallery' => 'array',
            'results' => 'array',
            'markets' => 'array',
            'is_featured' => 'boolean',
            'is_demo' => 'boolean',
            'is_active' => 'boolean',
            'seeded' => 'boolean',
        ];
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderByDesc('id');
    }

    public function scopeForMarket($query, ?string $code = null)
    {
        return \App\Support\Market::scopeForCurrentMarket($query);
    }

    public function demoBadgeLabel(): string
    {
        return $this->demo_label ?: 'Demo / concept project';
    }

    public function demoDisclaimerText(): string
    {
        return $this->demo_disclaimer
            ?: 'This is a fictional demo / concept case for illustration. Brand names are invented. Any metrics are scenario figures, not achieved client results.';
    }

    public function imageUrl(): ?string
    {
        return media_public_url($this->image);
    }
}
