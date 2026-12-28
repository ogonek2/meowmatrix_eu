<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class MediaAsset extends Model
{
    protected $fillable = [
        'disk',
        'path',
        'original_name',
        'mime_type',
        'size',
        'alt',
        'source_url',
    ];

    public function url(): string
    {
        return Storage::disk($this->disk)->url($this->path);
    }
}
