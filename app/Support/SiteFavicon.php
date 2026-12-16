<?php

namespace App\Support;

use Illuminate\Support\Str;

class SiteFavicon
{
    /**
     * Resolve the active favicon URL for <link rel="icon">.
     */
    public static function url(?array $site = null): string
    {
        $site ??= config('glowtide.site', []);
        $bg = $site['favicon_bg'] ?? 'transparent';
        $rendered = $site['favicon_rendered'] ?? null;

        if ($bg !== 'transparent' && ! empty($rendered)) {
            $path = (string) $rendered;

            return Str::startsWith($path, ['http://', 'https://'])
                ? $path
                : asset(ltrim(str_replace('public/', '', $path), '/'));
        }

        $favicon = trim((string) ($site['favicon'] ?? ''));
        if ($favicon === '') {
            $favicon = 'images/header.png';
        }

        return Str::startsWith($favicon, ['http://', 'https://'])
            ? $favicon
            : asset(ltrim(str_replace('public/', '', $favicon), '/'));
    }

    /**
     * Generate a rounded-square SVG favicon with the chosen background color
     * and return its relative public path, or null if source cannot be embedded.
     */
    public static function generateWithBackground(string $sourceRelativeOrUrl, string $bg): ?string
    {
        if (! in_array($bg, ['white', 'dark'], true)) {
            return null;
        }

        if (Str::startsWith($sourceRelativeOrUrl, ['http://', 'https://'])) {
            return null;
        }

        $relative = ltrim(str_replace('public/', '', $sourceRelativeOrUrl), '/');
        $fullPath = public_path($relative);

        if (! is_file($fullPath)) {
            return null;
        }

        $bytes = @file_get_contents($fullPath);
        if ($bytes === false || $bytes === '') {
            return null;
        }

        $ext = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
        $mime = match ($ext) {
            'svg' => 'image/svg+xml',
            'jpg', 'jpeg' => 'image/jpeg',
            'webp' => 'image/webp',
            'ico' => 'image/x-icon',
            default => 'image/png',
        };

        $fill = $bg === 'dark' ? '#022C22' : '#FFFFFF';
        $dataUri = 'data:'.$mime.';base64,'.base64_encode($bytes);

        $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64">
  <rect width="64" height="64" rx="16" fill="{$fill}"/>
  <image href="{$dataUri}" x="8" y="8" width="48" height="48" preserveAspectRatio="xMidYMid meet"/>
</svg>
SVG;

        $filename = 'favicon_rendered_'.date('Ymd_His').'_'.Str::random(5).'.svg';
        file_put_contents(public_path('images/'.$filename), $svg);

        return 'images/'.$filename;
    }
}
