<?php

namespace App\Services;

use App\Models\Project;
use App\Models\User;
use Illuminate\Support\Facades\File;

class SitemapGenerator
{
    /**
     * Resolve the canonical public base URL safely (works in both HTTP & CLI).
     */
    public static function resolveBaseUrl(?string $overrideUrl = null): string
    {
        if (!empty($overrideUrl)) {
            return rtrim($overrideUrl, '/');
        }

        if (!app()->runningInConsole()) {
            $requestRoot = rtrim(request()->getSchemeAndHttpHost(), '/');
            if (!empty($requestRoot) && !str_contains($requestRoot, 'localhost') && !str_contains($requestRoot, '127.0.0.1')) {
                return $requestRoot;
            }
        }

        $appUrl = rtrim((string) config('app.url', ''), '/');
        if (!empty($appUrl) && !str_contains($appUrl, 'localhost') && !str_contains($appUrl, '127.0.0.1')) {
            return $appUrl;
        }

        return 'https://thoriqpasya.my.id';
    }

    /**
     * Render clean XML sitemap string for search engines.
     */
    public static function render(?string $baseUrl = null): string
    {
        $base = self::resolveBaseUrl($baseUrl);
        $projects = Project::orderBy('updated_at', 'desc')->get();
        $user = User::first();

        $homeLastMod = optional($user)->updated_at
            ? $user->updated_at->tz('UTC')->toAtomString()
            : now()->tz('UTC')->toAtomString();

        $lines = [
            '<?xml version="1.0" encoding="UTF-8"?>',
            '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">',
            '    <url>',
            '        <loc>' . e($base . '/') . '</loc>',
            '        <lastmod>' . $homeLastMod . '</lastmod>',
            '        <changefreq>weekly</changefreq>',
            '        <priority>1.0</priority>',
            '    </url>',
        ];

        foreach ($projects as $project) {
            $lastMod = $project->updated_at
                ? $project->updated_at->tz('UTC')->toAtomString()
                : now()->tz('UTC')->toAtomString();

            $lines[] = '    <url>';
            $lines[] = '        <loc>' . e($base . '/projects/' . $project->id) . '</loc>';
            $lines[] = '        <lastmod>' . $lastMod . '</lastmod>';
            $lines[] = '        <changefreq>monthly</changefreq>';
            $lines[] = '        <priority>0.8</priority>';
            $lines[] = '    </url>';
        }

        $lines[] = '</urlset>';

        return implode("\n", $lines) . "\n";
    }

    /**
     * Write static public/sitemap.xml so Nginx serves it directly with HTTP 200.
     */
    public static function generate(?string $baseUrl = null): string
    {
        $xml = self::render($baseUrl);

        try {
            File::put(public_path('sitemap.xml'), $xml, true);
        } catch (\Throwable $e) {
            // Ignore write error if public/ is temporarily read-only
        }

        return $xml;
    }
}
