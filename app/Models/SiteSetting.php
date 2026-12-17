<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Pengaturan global key-value: logo, footer, sosial media, alamat kantor. */
class SiteSetting extends Model
{
    protected $fillable = ['key', 'value'];

    protected function casts(): array
    {
        return ['value' => 'array'];
    }

    /** Semua pengaturan sebagai array [key => value]. */
    public static function map(): array
    {
        return static::query()->pluck('value', 'key')->all();
    }

    /** Simpan banyak pengaturan sekaligus. */
    public static function put(array $pairs): void
    {
        foreach ($pairs as $key => $value) {
            static::updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
