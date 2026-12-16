<?php

namespace App\Support;

use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class ComingSoon
{
    /**
     * Get the merged coming soon settings.
     *
     * @return array<string, mixed>
     */
    public static function settings(): array
    {
        return array_merge([
            'enabled' => false,
            'active_from' => null,
            'active_until' => null,
            'badge_text' => 'Segera Hadir',
            'title' => 'Sesuatu yang Bermakna Sedang Disiapkan',
            'subtitle' => 'Website resmi Sekolah Alam Anak Saleh (SAANS) Malang sedang dalam tahap pembaruan untuk menghadirkan pengalaman yang lebih baik.',
            'shader_palette' => 'aurora',
            'logo' => 'images/header.png',
            'logo_bg' => 'white',
            'social_links' => [],
            'maps_links' => [],
        ], config('glowtide.coming_soon', []));
    }

    /**
     * Determine whether the coming soon page should currently be shown.
     */
    public static function isActive(?Carbon $now = null): bool
    {
        $settings = static::settings();

        if (empty($settings['enabled'])) {
            return false;
        }

        $now ??= now();

        if (! empty($settings['active_from'])) {
            $from = Carbon::parse($settings['active_from']);
            if ($now->lt($from)) {
                return false;
            }
        }

        if (! empty($settings['active_until'])) {
            $until = Carbon::parse($settings['active_until']);
            if ($now->gt($until)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Describe the current schedule state for the admin UI.
     *
     * @return array{state: string, label: string, tone: string}
     */
    public static function statusInfo(?Carbon $now = null): array
    {
        $settings = static::settings();

        if (empty($settings['enabled'])) {
            return [
                'state' => 'inactive',
                'label' => 'Nonaktif',
                'tone' => 'zinc',
            ];
        }

        $now ??= now();

        if (! empty($settings['active_from']) && $now->lt(Carbon::parse($settings['active_from']))) {
            return [
                'state' => 'scheduled',
                'label' => 'Terjadwal (Belum Mulai)',
                'tone' => 'amber',
            ];
        }

        if (! empty($settings['active_until']) && $now->gt(Carbon::parse($settings['active_until']))) {
            return [
                'state' => 'expired',
                'label' => 'Jadwal Berakhir (Nonaktif)',
                'tone' => 'zinc',
            ];
        }

        return [
            'state' => 'active',
            'label' => 'Sedang Aktif',
            'tone' => 'emerald',
        ];
    }

    /**
     * Get the raw coming soon gallery items.
     *
     * @return array<int, array{img: string, alt: string}>
     */
    public static function images(): array
    {
        $items = config('glowtide.coming_soon_images', []);

        return is_array($items) ? array_values($items) : [];
    }

    /**
     * Get the coming soon gallery items formatted for EdgeBlurMarqueeHero.
     *
     * @return array<int, array{src: string, alt: string}>
     */
    public static function marqueeImages(): array
    {
        $result = [];

        foreach (static::images() as $item) {
            if (empty($item['img'])) {
                continue;
            }

            $img = (string) $item['img'];
            $src = Str::startsWith($img, ['http://', 'https://'])
                ? $img
                : asset(ltrim(str_replace('public/', '', $img), '/'));

            $result[] = [
                'src' => $src,
                'alt' => (string) ($item['alt'] ?? 'SAANS'),
            ];
        }

        return $result;
    }

    /**
     * Resolve the logo URL for the coming soon page.
     */
    public static function logoUrl(): string
    {
        $logo = trim((string) (static::settings()['logo'] ?? ''));

        if ($logo === '') {
            $logo = 'images/header.png';
        }

        return Str::startsWith($logo, ['http://', 'https://'])
            ? $logo
            : asset(ltrim(str_replace('public/', '', $logo), '/'));
    }

    /**
     * Get the normalized list of Google Maps links for the coming soon page.
     *
     * @return array<int, array{label: string, url: string}>
     */
    public static function mapsLinks(): array
    {
        $settings = static::settings();
        $links = $settings['maps_links'] ?? [];

        if (is_array($links) && $links !== []) {
            return array_values(array_filter($links, fn ($item) => ! empty($item['url']) && ! empty($item['label'])));
        }

        if (! empty($settings['maps_url'])) {
            return [[
                'label' => trim((string) ($settings['maps_label'] ?? '')) ?: 'Lihat Lokasi di Google Maps',
                'url' => (string) $settings['maps_url'],
            ]];
        }

        return [];
    }
}
