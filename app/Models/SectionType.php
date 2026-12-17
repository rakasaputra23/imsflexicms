<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SectionType extends Model
{
    protected $fillable = [
        'name', 'slug', 'description', 'category',
        'schema', 'default_content', 'version', 'status',
    ];

    protected function casts(): array
    {
        return [
            'schema' => 'array',
            'default_content' => 'array',
            'version' => 'integer',
        ];
    }

    public function pageSections(): HasMany
    {
        return $this->hasMany(PageSection::class);
    }
}
