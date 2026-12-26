<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Portfolio extends Model
{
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
            'is_featured' => 'boolean',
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

    public function imageUrl(): ?string
    {
        return media_public_url($this->image);
    }
}
