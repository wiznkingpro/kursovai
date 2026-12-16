<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Article extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'category',
        'image',
        'excerpt',
        'content',
        'authors',
        'is_featured',
        'published_at',
    ];

    protected $casts = [
        'authors' => 'array',
        'is_featured' => 'boolean',
        'published_at' => 'datetime',
    ];

    public function getContentAttribute(?string $value): string
    {
        if ($value && str_ends_with($value, '.txt') && Storage::disk('local')->exists($value)) {
            return Storage::disk('local')->get($value);
        }

        return $value ?? '';
    }
}
