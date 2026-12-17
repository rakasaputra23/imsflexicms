<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ThemeSetting extends Model
{
    protected $fillable = ['theme_id', 'group', 'key', 'value'];

    public function theme(): BelongsTo
    {
        return $this->belongsTo(Theme::class);
    }
}
