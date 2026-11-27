<?php

namespace App\Support;

use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class IconLibrary
{
    public static function icons(): array
    {
        static $icons = null;

        if ($icons !== null) {
            return $icons;
        }

        $icons = [];

        foreach (Heroicon::cases() as $icon) {
            if (str_starts_with($icon->value, 'o-')) {
                $icons[substr($icon->value, 2)] = $icon;
            }
        }

        return $icons;
    }

    public static function options(): array
    {
        $options = [];

        foreach (self::icons() as $key => $icon) {
            $options[$key] = Str::headline($key);
        }

        natcasesort($options);

        return $options;
    }

    public static function visibleOptions(
        ?string $search,
        ?string $selected
    ): array {
        $all = self::options();
        $search = Str::lower(trim($search ?? ''));

        if ($search === '') {
            $options = [];

            foreach ([
                'users',
                'calendar-days',
                'clock',
                'chart-bar',
                'document-text',
                'wallet',
                'building-office',
                'check-circle',
                'briefcase',
                'globe-alt',
                'shield-check',
                'star',
            ] as $key) {
                if (isset($all[$key])) {
                    $options[$key] = $all[$key];
                }
            }
        } else {
            $options = array_filter(
                $all,
                fn (string $label, string $key): bool =>
                    str_contains(
                        Str::lower($label . ' ' . $key),
                        $search
                    ),
                ARRAY_FILTER_USE_BOTH,
            );

            $options = array_slice(
                $options,
                0,
                24,
                preserve_keys: true
            );
        }

        if ($selected !== null && isset($all[$selected])) {
            $options[$selected] = $all[$selected];
        }

        return $options;
    }

    public static function resolve(?string $key): Heroicon
    {
        return self::icons()[$key ?? '']
            ?? Heroicon::OutlinedPhoto;
    }

    public static function svg(
        ?string $key,
        string $class = ''
    ): string {
        return svg(
            'heroicon-' . self::resolve($key)->value,
            $class
        )->toHtml();
    }

    public static function imageUrl(mixed $state): ?string
    {
        $file = is_array($state) ? reset($state) : $state;

        if ($file instanceof TemporaryUploadedFile) {
            try {
                return $file->temporaryUrl();
            } catch (\Throwable) {
                return null;
            }
        }

        if (is_string($file) && $file !== '') {
            return Storage::disk('public')->url($file);
        }

        return null;
    }
}