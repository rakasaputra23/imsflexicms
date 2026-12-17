<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PageSection extends Model
{
    protected $fillable = [
        'page_id', 'section_type_id', 'name', 'position',
        'is_visible', 'schema_version', 'content', 'settings',
    ];

    protected function casts(): array
    {
        return [
            'is_visible' => 'boolean',
            'content' => 'array',
            'settings' => 'array',
        ];
    }

    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class);
    }

    public function type(): BelongsTo
    {
        return $this->belongsTo(SectionType::class, 'section_type_id');
    }
}
