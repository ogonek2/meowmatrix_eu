<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamMember extends Model
{
    protected $fillable = [
        'source_key',
        'slug',
        'name',
        'role',
        'short_bio',
        'bio',
        'photo',
        'technologies',
        'color',
        'experience_years',
        'seniority_level',
        'location',
        'linkedin_url',
        'github_url',
        'portfolio_url',
        'sort_order',
        'is_active',
        'show_on_detail_page',
        'seeded',
    ];

    protected function casts(): array
    {
        return [
            'technologies' => 'array',
            'is_active' => 'boolean',
            'show_on_detail_page' => 'boolean',
            'seeded' => 'boolean',
        ];
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    public function photoUrl(): ?string
    {
        return media_public_url($this->photo);
    }
}
