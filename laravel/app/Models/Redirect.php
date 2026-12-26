<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Redirect extends Model
{
    protected $fillable = [
        'from_path',
        'to_path',
        'status_code',
        'is_active',
        'source_key',
        'seeded',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'seeded' => 'boolean',
            'status_code' => 'integer',
        ];
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public static function normalizePath(string $path): string
    {
        $path = '/'.ltrim($path, '/');
        if ($path !== '/' && str_ends_with($path, '/')) {
            $path = rtrim($path, '/');
        }

        return $path;
    }
}
