<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    use HasTranslations;

    /**
     * @var list<string>
     */
    protected array $translatable = [
        'question',
        'answer',
    ];

    protected $fillable = [
        'source_key',
        'question',
        'answer',
        'sort_order',
        'is_active',
        'seeded',
    ];

    protected function casts(): array
    {
        return [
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
        return $query->orderBy('sort_order')->orderBy('id');
    }
}
