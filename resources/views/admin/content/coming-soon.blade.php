@extends('layouts.admin')

@section('title', 'Halaman Coming Soon')
@section('page_title', 'Halaman Coming Soon')

@section('content')
<div class="space-y-6">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-zinc-200 pb-5">
        <div>
            <div class="flex items-center gap-2.5">
                <h1 class="text-xl font-bold tracking-tight text-zinc-900">Halaman Coming Soon (Shader)</h1>
                @php
                    $badgeClasses = match ($statusInfo['tone']) {
                        'emerald' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                        'amber' => 'bg-amber-50 text-amber-700 border-amber-200',
                        default => 'bg-zinc-100 text-zinc-600 border-zinc-200',
                    };
                    $dotClass = match ($statusInfo['tone']) {
                        'emerald' => 'bg-emerald-500 animate-pulse',
                        'amber' => 'bg-amber-500',
                        default => 'bg-zinc-400',
                    };
                @endphp
                <span class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-0.5 text-[11px] font-semibold {{ $badgeClasses }}">
                    <span class="h-1.5 w-1.5 rounded-full {{ $dotClass }}"></span>
                    {{ $statusInfo['label'] }}
                </span>
            </div>
            <p class="text-xs text-zinc-500 mt-1">Aktifkan, nonaktifkan, atau jadwalkan halaman Coming Soon bergaya WebGL shader untuk pengunjung publik.</p>
        </div>

        <a href="{{ route('admin.coming-soon.preview') }}" target="_blank" class="inline-flex items-center gap-2 rounded-lg border border-zinc-200 bg-white px-3.5 py-2 text-xs font-semibold text-zinc-700 shadow-2xs hover:bg-zinc-50 hover:text-zinc-900 transition-colors shrink-0">
            <svg class="h-3.5 w-3.5 text-zinc-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
            <span>Pratinjau Halaman</span>
        </a>
    </div>

    <!-- Form Card -->
    <form action="{{ route('admin.coming-soon.update') }}" method="POST" class="space-y-6">
        @csrf

        <!-- Activation & Schedule Card -->
        <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-2xs space-y-5">
            <h2 class="text-sm font-semibold text-zinc-900 border-b border-zinc-100 pb-3">Status &amp; Jadwal Tayang</h2>

            <label for="enabled" class="flex items-start justify-between gap-4 rounded-xl border border-zinc-200/80 bg-zinc-50/70 p-4 cursor-pointer hover:bg-zinc-50 transition-colors">
                <div class="space-y-1">
                    <span class="block text-sm font-semibold text-zinc-900">Aktifkan Halaman Coming Soon</span>
                    <span class="block text-xs text-zinc-500">Jika aktif, pengunjung yang membuka halaman utama website akan melihat halaman Coming Soon (panel admin dan halaman login tetap bisa diakses).</span>
                </div>
                <div class="relative inline-flex items-center shrink-0 pt-0.5">
                    <input type="hidden" name="enabled" value="0">
                    <input
                        type="checkbox"
                        id="enabled"
                        name="enabled"
                        value="1"
                        {{ old('enabled', $comingSoon['enabled'] ?? false) ? 'checked' : '' }}
                        class="peer sr-only"
                    >
                    <div class="h-6 w-11 rounded-full bg-zinc-300 transition-colors peer-checked:bg-zinc-900 peer-focus:ring-2 peer-focus:ring-zinc-950 peer-focus:ring-offset-2 after:absolute after:left-0.5 after:top-1 after:h-5 after:w-5 after:rounded-full after:bg-white after:shadow-xs after:transition-transform peer-checked:after:translate-x-5"></div>
                </div>
            </label>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="space-y-1.5">
                    <label for="active_from" class="block text-xs font-semibold text-zinc-700">Mulai Aktif (Opsional)</label>
                    <input
                        type="datetime-local"
                        id="active_from"
                        name="active_from"
                        value="{{ old('active_from', !empty($comingSoon['active_from']) ? \Illuminate\Support\Carbon::parse($comingSoon['active_from'])->format('Y-m-d\TH:i') : '') }}"
                        class="w-full rounded-lg border border-zinc-200 px-3.5 py-2 text-sm text-zinc-900 shadow-2xs focus:border-zinc-950 focus:outline-hidden focus:ring-1 focus:ring-zinc-950"
                    >
                    <p class="text-[11px] text-zinc-400">Kosongkan jika ingin langsung aktif saat tombol di atas dinyalakan.</p>
                </div>

                <div class="space-y-1.5">
                    <label for="active_until" class="block text-xs font-semibold text-zinc-700">Nonaktif Otomatis Pada (Opsional)</label>
                    <input
                        type="datetime-local"
                        id="active_until"
                        name="active_until"
                        value="{{ old('active_until', !empty($comingSoon['active_until']) ? \Illuminate\Support\Carbon::parse($comingSoon['active_until'])->format('Y-m-d\TH:i') : '') }}"
                        class="w-full rounded-lg border border-zinc-200 px-3.5 py-2 text-sm text-zinc-900 shadow-2xs focus:border-zinc-950 focus:outline-hidden focus:ring-1 focus:ring-zinc-950"
                    >
                    <p class="text-[11px] text-zinc-400">Kosongkan jika halaman tetap aktif sampai Anda matikan secara manual.</p>
                </div>
            </div>
        </div>

        <!-- Content & Shader Appearance Card -->
        <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-2xs space-y-5">
            <h2 class="text-sm font-semibold text-zinc-900 border-b border-zinc-100 pb-3">Tampilan &amp; Teks Halaman</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="space-y-1.5">
                    <label for="badge_text" class="block text-xs font-semibold text-zinc-700">Label Badge</label>
                    <input
                        type="text"
                        id="badge_text"
                        name="badge_text"
                        value="{{ old('badge_text', $comingSoon['badge_text'] ?? 'Segera Hadir') }}"
                        required
                        class="w-full rounded-lg border border-zinc-200 px-3.5 py-2 text-sm text-zinc-900 shadow-2xs focus:border-zinc-950 focus:outline-hidden focus:ring-1 focus:ring-zinc-950"
                    >
                    <p class="text-[11px] text-zinc-400">Contoh: Segera Hadir, Coming Soon, Dalam Pemeliharaan</p>
                </div>

                <div class="space-y-1.5">
                    <label for="shader_palette" class="block text-xs font-semibold text-zinc-700">Tema Warna Shader</label>
                    <select
                        id="shader_palette"
                        name="shader_palette"
                        class="w-full rounded-lg border border-zinc-200 bg-white px-3.5 py-2 text-sm text-zinc-900 shadow-2xs focus:border-zinc-950 focus:outline-hidden focus:ring-1 focus:ring-zinc-950"
                    >
                        @php $palette = old('shader_palette', $comingSoon['shader_palette'] ?? 'aurora'); @endphp
                        <option value="aurora" {{ $palette === 'aurora' ? 'selected' : '' }}>Aurora (Hijau Zamrud &amp; Biru Langit)</option>
                        <option value="nebula" {{ $palette === 'nebula' ? 'selected' : '' }}>Nebula (Indigo &amp; Violet)</option>
                        <option value="ember" {{ $palette === 'ember' ? 'selected' : '' }}>Ember (Emas Hangat &amp; Amber)</option>
                    </select>
                    <p class="text-[11px] text-zinc-400">Palet warna animasi shader WebGL pada latar belakang.</p>
                </div>
            </div>

            <div class="space-y-1.5">
                <label for="title" class="block text-xs font-semibold text-zinc-700">Judul Utama</label>
                <input
                    type="text"
                    id="title"
                    name="title"
                    value="{{ old('title', $comingSoon['title'] ?? '') }}"
                    required
                    class="w-full rounded-lg border border-zinc-200 px-3.5 py-2 text-sm text-zinc-900 shadow-2xs focus:border-zinc-950 focus:outline-hidden focus:ring-1 focus:ring-zinc-950"
                >
            </div>

            <div class="space-y-1.5">
                <label for="subtitle" class="block text-xs font-semibold text-zinc-700">Deskripsi Singkat</label>
                <textarea
                    id="subtitle"
                    name="subtitle"
                    rows="3"
                    class="w-full rounded-lg border border-zinc-200 px-3.5 py-2 text-sm text-zinc-900 shadow-2xs focus:border-zinc-950 focus:outline-hidden focus:ring-1 focus:ring-zinc-950"
                >{{ old('subtitle', $comingSoon['subtitle'] ?? '') }}</textarea>
            </div>
        </div>

        <!-- Submit Footer -->
        <div class="flex items-center justify-end gap-3 pt-4">
            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center justify-center rounded-lg border border-zinc-200 bg-white px-4 py-2 text-xs font-semibold text-zinc-700 shadow-2xs hover:bg-zinc-50 transition-colors">
                Batal
            </a>
            <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-zinc-900 px-5 py-2 text-xs font-semibold text-white shadow-xs hover:bg-zinc-800 transition-colors cursor-pointer">
                Simpan Pengaturan
            </button>
        </div>
    </form>

</div>
@endsection
