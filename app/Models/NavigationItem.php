<?php

namespace App\Models;

use App\Sections\Html;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class NavigationItem extends Model
{
    protected $fillable = [
        'navigation_menu_id', 'parent_id', 'page_id', 'label', 'label_en',
        'url', 'position', 'is_active', 'opens_in_new_tab',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'opens_in_new_tab' => 'boolean'];
    }

    public function menu(): BelongsTo
    {
        return $this->belongsTo(NavigationMenu::class, 'navigation_menu_id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('position');
    }

    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class);
    }

    /** Tujuan link: halaman internal jika dipilih, selain itu URL manual (disaring). */
    public function href(): string
    {
        if ($this->page) {
            return $this->page->publicUrl();
        }

        return Html::url($this->url);
    }

    /** Label sesuai bahasa aktif; jika terjemahan kosong, pakai label bahasa Indonesia. */
    public function localizedLabel(): string
    {
        if (app()->getLocale() === 'en' && filled($this->label_en)) {
            return $this->label_en;
        }

        return $this->label;
    }
}
