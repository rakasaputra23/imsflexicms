<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Media extends Model
{
    protected $table = 'media';

    protected $fillable = [
        'name', 'file_name', 'path', 'disk', 'mime_type',
        'size', 'width', 'height', 'alt_text', 'uploaded_by',
    ];

    public function url(): string
    {
        return Storage::disk($this->disk)->url($this->path);
    }
}
