<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    public const DRAFT = 'draft';
    public const PUBLISHED = 'published';

    protected $table = 'news';

    protected $fillable = [
        'title', 'title_en', 'slug', 'excerpt', 'excerpt_en',
        'body', 'body_en', 'thumbnail', 'status', 'published_at',
    ];

    protected function casts(): array
    {
        return ['published_at' => 'datetime'];
    }

    protected static function booted(): void
    {
        static::saving(function (News $news) {
            if ($news->status === self::PUBLISHED && ! $news->published_at) {
                $news->published_at = now();
            }
        });
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', self::PUBLISHED)
            ->where(fn (Builder $q) => $q->whereNull('published_at')->orWhere('published_at', '<=', now()));
    }

    /** Ambil field sesuai bahasa aktif; jika terjemahan kosong, pakai bahasa Indonesia. */
    public function localized(string $field): ?string
    {
        if (app()->getLocale() === 'en' && filled($this->{$field.'_en'})) {
            return $this->{$field.'_en'};
        }

        return $this->{$field};
    }
}
