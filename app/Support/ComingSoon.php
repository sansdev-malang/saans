<?php

namespace App\Support;

use Illuminate\Support\Carbon;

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
}
