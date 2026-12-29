<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Page extends Model
{
    public const DRAFT = 'draft';
    public const PUBLISHED = 'published';
    public const ARCHIVED = 'archived';

    /** Slug yang tidak boleh dipakai karena bentrok dengan route sistem. */
    public const RESERVED_SLUGS = ['admin', 'preview', 'storage', 'livewire', 'up', 'api', 'berita', 'lang', 'produk'];

    protected $fillable = [
        'title', 'slug', 'status', 'is_homepage',
        'seo_title', 'seo_description', 'seo_meta', 'published_at',
    ];

    protected function casts(): array
    {
        return [
            'is_homepage' => 'boolean',
            'seo_meta' => 'array',
            'published_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Page $page) {
            // Catat waktu publish pertama kali
            if ($page->status === self::PUBLISHED && ! $page->published_at) {
                $page->published_at = now();
            }
        });

        static::saved(function (Page $page) {
            // Hanya satu halaman yang boleh menjadi homepage
            if ($page->is_homepage) {
                static::query()
                    ->where('id', '!=', $page->id)
                    ->where('is_homepage', true)
                    ->update(['is_homepage' => false]);
            }
        });
    }

    public function sections(): HasMany
    {
        return $this->hasMany(PageSection::class)->orderBy('position');
    }

    public function revisions(): HasMany
    {
        return $this->hasMany(PageRevision::class)->latest('id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', self::PUBLISHED);
    }

    public function publicUrl(): string
    {
        return $this->is_homepage ? url('/') : url('/'.$this->slug);
    }
}
