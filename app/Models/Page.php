<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'content',
        'template',
        'is_active',
        'meta_title',
        'meta_description',
        'custom_fields',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'custom_fields' => 'array',
    ];

    // Automatically generate slug from title
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($page) {
            if (empty($page->slug)) {
                $page->slug = str($page->title)->slug();
            }
        });

        static::updating(function ($page) {
            if ($page->isDirty('title') && empty($page->slug)) {
                $page->slug = str($page->title)->slug();
            }
        });
    }

    // Scope for active pages
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
