<?php

namespace App\Sections;

use App\Models\Page;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Illuminate\Support\Str;

/**
 * Dynamic Field Generator (versi dasar): mengubah schema section type menjadi komponen form Filament.
 * Format field: ['key'=>'heading','label'=>'Heading','type'=>'text','required'=>true, 'fields'=>[...] (repeater)]
 */
class FieldFactory
{
    public static function components(array $fields, ?string $prefix = 'content'): array
    {
        $components = [];

        foreach ($fields as $f) {
            if (! is_array($f) || empty($f['key'])) {
                continue;
            }

            $components[] = self::make($f, $prefix);

            // Field 'translatable' otomatis mendapat pasangan versi English (key + "_en").
            if (! empty($f['translatable']) && in_array($f['type'] ?? 'text', ['text', 'textarea', 'richtext'], true)) {
                $en = $f;
                $en['key'] = $f['key'].'_en';
                $en['label'] = ($f['label'] ?? $f['key']).' (English)';
                $en['required'] = false;
                unset($en['translatable']);
                $components[] = self::make($en, $prefix);
            }
        }

        return $components;
    }

    /** Judul item repeater diambil dari teks pertama yang terisi. */
    private static function itemTitle(array $state): ?string
    {
        foreach (['title', 'name', 'label', 'tagline', 'heading', 'caption'] as $key) {
            if (is_string($state[$key] ?? null) && filled($state[$key])) {
                return Str::limit(strip_tags($state[$key]), 60);
            }
        }

        return 'Item';
    }

    public static function make(array $f, ?string $prefix)
    {
        $name = $prefix ? $prefix.'.'.$f['key'] : $f['key'];
        $options = $f['options'] ?? ['Opsi 1', 'Opsi 2'];

        $component = match ($f['type'] ?? 'text') {
            'textarea' => Textarea::make($name)->rows(3),
            'richtext' => RichEditor::make($name),
            'image' => FileUpload::make($name)->image()->disk('public')->directory('sections'),
            'file' => FileUpload::make($name)->disk('public')->directory('documents')
                ->acceptedFileTypes(['application/pdf']),
            'gallery' => FileUpload::make($name)->image()->multiple()->reorderable()->disk('public')->directory('sections'),
            // Menerima juga tautan relatif, anchor, mailto, dan tel (sama dengan yang diterima Html::url).
            'url' => TextInput::make($name)->maxLength(2048)->rule('regex:~^\s*(https?://|mailto:|tel:|/|#)~i')
                ->validationMessages(['regex' => 'Awali dengan https://, mailto:, tel:, / atau #.']),
            // Pilih halaman yang sudah dibuat; nilai yang disimpan adalah slug-nya.
            'page' => Select::make($name)
                ->options(fn () => Page::query()->orderBy('title')->pluck('title', 'slug')->all())
                ->searchable()
                ->placeholder('— tidak ada tautan —'),
            // Pilih produk dari katalog; nilai yang disimpan adalah slug halaman detailnya.
            'product' => Select::make($name)
                ->options(fn () => collect(Products::all())->map(fn ($p) => $p['item']['title'].' ('.$p['page']->title.')')->all())
                ->searchable()
                ->placeholder('— pakai URL manual —')
                // Produk yang sudah dihapus dikosongkan agar form tetap bisa disimpan.
                ->afterStateHydrated(function (Select $component, $state) {
                    if (filled($state) && ! isset(Products::all()[$state])) {
                        $component->state(null);
                    }
                }),
            'date' => DatePicker::make($name),
            'number' => TextInput::make($name)->numeric(),
            'boolean' => Toggle::make($name),
            'color' => ColorPicker::make($name),
            'select' => Select::make($name)->options(array_combine($options, $options)),
            // Pilihan diambil dari repeater lain di section yang sama ('source' => key repeater-nya).
            'select_from' => Select::make($name)
                ->options(fn ($get): array => collect($get('../../'.$f['source']))
                    ->pluck('name')->filter()->mapWithKeys(fn ($v) => [$v => $v])->all())
                ->placeholder('— pilih —'),
            'alignment' => Select::make($name)->options(['left' => 'Kiri', 'center' => 'Tengah', 'right' => 'Kanan']),
            'repeater' => Repeater::make($name)
                ->schema(self::components($f['fields'] ?? [], null))
                ->collapsible()
                ->collapsed()
                ->itemLabel(fn (array $state): ?string => self::itemTitle($state))
                ->addActionLabel('Tambah '.mb_strtolower($f['label'] ?? 'item'))
                ->defaultItems(0),
            default => TextInput::make($name),
        };

        $component->label($f['label'] ?? $f['key']);

        $help = $f['help'] ?? match ($f['type'] ?? 'text') {
            'image' => 'Unggah gambar (JPG, PNG, atau WebP).',
            'gallery' => 'Bisa memilih beberapa gambar; geser untuk mengurutkan.',
            'file' => 'Hanya file PDF.',
            'url' => 'Contoh: https://contoh.com, /kontak, mailto:nama@contoh.com, atau #.',
            'page' => 'Pilih halaman tujuan yang sudah dibuat.',
            'repeater' => 'Klik judul item untuk membuka; geser untuk mengubah urutan.',
            default => null,
        };

        if ($help) {
            $component->helperText($help);
        }

        // Perbarui form begitu kolom selesai diisi, agar pilihan yang bergantung padanya ikut berubah.
        if (! empty($f['live'])) {
            $component->live(onBlur: true);
        }

        if (($f['type'] ?? 'text') !== 'repeater') {
            $component->required((bool) ($f['required'] ?? false));
        }

        return $component;
    }
}
