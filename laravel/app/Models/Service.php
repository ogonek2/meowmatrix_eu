<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    use HasTranslations;

    /**
     * @var list<string>
     */
    protected array $translatable = [
        'title',
        'slug',
        'lead',
        'description',
        'content',
        'benefits',
        'features',
        'process_steps',
        'target_audience',
        'duration_note',
        'price_note',
        'cta_title',
        'cta_subtitle',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'og_title',
        'og_description',
    ];

    protected $fillable = [
        'source_key',
        'parent_id',
        'title',
        'slug',
        'lead',
        'description',
        'content',
        'benefits',
        'features',
        'process_steps',
        'target_audience',
        'duration_note',
        'price_note',
        'cta_title',
        'cta_subtitle',
        'extra_blocks',
        'technologies',
        'icon',
        'image',
        'color',
        'sort_order',
        'is_active',
        'listing_type',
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
            'benefits' => 'array',
            'features' => 'array',
            'process_steps' => 'array',
            'extra_blocks' => 'array',
            'is_active' => 'boolean',
            'seeded' => 'boolean',
        ];
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('sort_order');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeRoots($query)
    {
        return $query->whereNull('parent_id');
    }

    public function scopeInMainList($query)
    {
        return $query->where('listing_type', 1);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('title');
    }

    public function getPathAttribute(): string
    {
        if ($this->parent_id === null) {
            return $this->slug;
        }

        $parent = $this->relationLoaded('parent')
            ? $this->parent
            : $this->parent()->select('slug')->first();

        return ($parent?->slug ?? $this->slug).'/'.$this->slug;
    }

    public function imageUrl(): ?string
    {
        return media_public_url($this->image);
    }
}
