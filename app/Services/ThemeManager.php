<?php

namespace App\Services;

use Illuminate\Support\Facades\File;

class ThemeManager
{
    public const DEFAULT_THEME = 'sticker3d';

    public const THEMES = [
        'sticker3d',
        'editorial',
    ];

    /**
     * Path to the local JSON file storing the active public theme.
     * Stored in storage/app/ (gitignored) so git pull never overwrites it
     * and zero database migrations are required.
     */
    protected static function storagePath(): string
    {
        return storage_path('app/active_theme.json');
    }

    /**
     * Get the currently active theme slug (strictly validated against whitelist).
     */
    public static function current(): string
    {
        $path = self::storagePath();

        if (!File::exists($path)) {
            return self::DEFAULT_THEME;
        }

        try {
            $data = json_decode((string) File::get($path), true);
            $theme = is_array($data) ? ($data['theme'] ?? null) : null;

            if (is_string($theme) && in_array($theme, self::THEMES, true)) {
                return $theme;
            }
        } catch (\Throwable $e) {
            return self::DEFAULT_THEME;
        }

        return self::DEFAULT_THEME;
    }

    /**
     * Safely persist the active theme slug.
     */
    public static function set(string $theme): string
    {
        if (!in_array($theme, self::THEMES, true)) {
            throw new \InvalidArgumentException("Tema '{$theme}' tidak valid.");
        }

        $path = self::storagePath();
        $dir = dirname($path);

        if (!File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        $payload = json_encode([
            'theme' => $theme,
            'updated_at' => now()->toIso8601String(),
        ], JSON_PRETTY_PRINT);

        File::put($path, (string) $payload, true);

        return $theme;
    }

    /**
     * Metadata for rendering the 1-Click Theme Switcher cards in the CMS Dashboard.
     */
    public static function all(): array
    {
        return [
            'sticker3d' => [
                'key' => 'sticker3d',
                'name' => '3D Sticker Canvas',
                'badge' => 'INTERAKTIF 3D',
                'tagline' => 'Papan stiker 3D interaktif dengan WebGL, prop meja 3D, preloader logo 3D, dan modal kertas arsip.',
                'palette' => ['#EBEBD8', '#9BA685', '#637544', '#455230'],
                'preview_bg' => 'from-[#EBEBD8] via-[#d7dec6] to-[#9BA685]',
                'preview_accent' => '#455230',
            ],
            'editorial' => [
                'key' => 'editorial',
                'name' => 'Editorial Modernist',
                'badge' => 'KLASIK EDITORIAL',
                'tagline' => 'Tata letak majalah editorial dengan animasi scroll Postcard, Odometer tahun, dan galeri horizontal.',
                'palette' => ['#131B2B', '#2F4A63', '#5B91A3', '#607938'],
                'preview_bg' => 'from-[#131B2B] via-[#2F4A63] to-[#5B91A3]',
                'preview_accent' => '#607938',
            ],
        ];
    }
}
