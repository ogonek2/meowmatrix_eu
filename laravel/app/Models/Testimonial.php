<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    use HasTranslations;

    /**
     * @var list<string>
     */
    protected array $translatable = [
        'client_name',
        'client_position',
        'client_company',
        'content',
    ];

    protected $fillable = [
        'source_key',
        'client_name',
        'client_position',
        'client_company',
        'content',
        'rating',
        'avatar',
        'sort_order',
        'is_active',
        'seeded',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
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

    public function avatarUrl(): ?string
    {
        return media_public_url($this->avatar);
    }
}
