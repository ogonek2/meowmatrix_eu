<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TeamMember extends Model
{
    use HasTranslations;

    /**
     * @var list<string>
     */
    protected array $translatable = [
        'name',
        'slug',
        'role',
        'short_bio',
        'bio',
        'location',
    ];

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

    /**
     * Prefer a transparent PNG sibling for free cut-out compositions.
     * Does not change CMS/storage paths — only chooses which file to display.
     */
    public function cutoutPhotoUrl(): ?string
    {
        if (! is_string($this->photo) || $this->photo === '') {
            return null;
        }

        if (Str::endsWith(Str::lower($this->photo), '.png')) {
            return media_public_url($this->photo);
        }

        $png = (string) preg_replace('/\.(jpe?g|webp)$/i', '.png', $this->photo);
        if ($png !== $this->photo && Storage::disk('public')->exists(ltrim($png, '/'))) {
            return media_public_url($png);
        }

        return $this->photoUrl();
    }
}
