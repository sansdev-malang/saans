@extends('layouts.admin')

@section('title', 'Halaman Coming Soon')
@section('page_title', 'Halaman Coming Soon')

@section('content')
@php
    $currentLogo = old('logo', $comingSoon['logo'] ?? 'images/header.png');
    $currentLogoBg = old('logo_bg', $comingSoon['logo_bg'] ?? 'white');
    $currentPalette = old('shader_palette', $comingSoon['shader_palette'] ?? 'aurora');
    $currentBadge = old('badge_text', $comingSoon['badge_text'] ?? 'Segera Hadir');
    $currentTitle = old('title', $comingSoon['title'] ?? '');
    $currentSubtitle = old('subtitle', $comingSoon['subtitle'] ?? '');
    $isEnabled = (bool) old('enabled', $comingSoon['enabled'] ?? false);

    $logoPreviewUrl = \Illuminate\Support\Str::startsWith($currentLogo, ['http://', 'https://'])
        ? $currentLogo
        : asset(ltrim(str_replace('public/', '', $currentLogo), '/'));

    $logoPreviewBgClass = match ($currentLogoBg) {
        'dark' => 'bg-emerald-950 border-emerald-800',
        'glass' => 'bg-white/20 border-white/30 backdrop-blur-md',
        'transparent' => 'bg-transparent border-transparent shadow-none',
        default => 'bg-white border-zinc-200',
    };

    $socialLinks = old('social_links', $comingSoon['social_links'] ?? []);
    if (! is_array($socialLinks)) {
        $socialLinks = [];
    }

    $badgeClasses = match ($statusInfo['tone']) {
        'emerald' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
        'amber' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
        default => 'bg-zinc-100 text-zinc-700 ring-zinc-500/20',
    };
    $dotClass = match ($statusInfo['tone']) {
        'emerald' => 'bg-emerald-500 animate-pulse',
        'amber' => 'bg-amber-500',
        default => 'bg-zinc-400',
    };

    $paletteNames = [
        'aurora' => 'Aurora (Hijau & Biru)',
        'nebula' => 'Nebula (Indigo & Violet)',
        'ember' => 'Ember (Emas & Amber)',
    ];
@endphp

<div class="space-y-6">

    <!-- Executive Header -->
    <div class="relative overflow-hidden rounded-2xl border border-zinc-200/80 bg-white p-6 shadow-2xs">
        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
            <div class="space-y-1.5">
                <div class="flex flex-wrap items-center gap-2.5">
                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-[11px] font-semibold ring-1 ring-inset {{ $badgeClasses }}">
                        <span class="h-1.5 w-1.5 rounded-full {{ $dotClass }}"></span>
                        {{ $statusInfo['label'] }}
                    </span>
                    <span class="text-xs text-zinc-300">•</span>
                    <span class="text-xs font-medium text-zinc-500">WebGL Edge-Blur Marquee</span>
                </div>
                <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-zinc-900">Manajemen Halaman Coming Soon</h1>
                <p class="text-xs sm:text-sm text-zinc-500 max-w-2xl">
                    Atur jadwal tayang, identitas visual, tautan sosial media, dan galeri foto khusus halaman Coming Soon dalam satu ruang kerja terstruktur.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                <a href="{{ route('admin.coming-soon.preview') }}" target="_blank" class="inline-flex items-center gap-2 rounded-xl bg-zinc-900 px-4 py-2.5 text-xs font-semibold text-white shadow-xs hover:bg-zinc-800 transition-all">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    <span>Pratinjau Live</span>
                </a>
                <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 rounded-xl border border-zinc-200 bg-white px-4 py-2.5 text-xs font-semibold text-zinc-700 shadow-2xs hover:bg-zinc-50 transition-colors">
                    <span>Kembali</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Quick Summary Strip -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="rounded-xl border border-zinc-200/80 bg-white p-4 shadow-2xs flex items-center justify-between gap-3">
            <div>
                <p class="text-[11px] font-medium text-zinc-500">Status Publikasi</p>
                <p class="text-sm font-bold text-zinc-900 mt-0.5">{{ $statusInfo['label'] }}</p>
            </div>
            <div class="h-9 w-9 rounded-lg bg-zinc-100 flex items-center justify-center text-zinc-700">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>

        <div class="rounded-xl border border-zinc-200/80 bg-white p-4 shadow-2xs flex items-center justify-between gap-3">
            <div class="min-w-0">
                <p class="text-[11px] font-medium text-zinc-500">Tema Shader</p>
                <p class="text-sm font-bold text-zinc-900 mt-0.5 truncate">{{ $paletteNames[$currentPalette] ?? 'Aurora' }}</p>
            </div>
            <div class="h-9 w-9 shrink-0 rounded-full border p-1 flex items-center justify-center {{ $logoPreviewBgClass }}">
                <img src="{{ $logoPreviewUrl }}" alt="Logo" class="h-6 w-6 object-contain">
            </div>
        </div>

        <div class="rounded-xl border border-zinc-200/80 bg-white p-4 shadow-2xs flex items-center justify-between gap-3">
            <div>
                <p class="text-[11px] font-medium text-zinc-500">Aset &amp; Tautan</p>
                <p class="text-sm font-bold text-zinc-900 mt-0.5">{{ count($galleryImages) }} Foto • {{ count($socialLinks) }} Sosial Media</p>
            </div>
            <div class="h-9 w-9 rounded-lg bg-zinc-100 flex items-center justify-center text-zinc-700">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </div>
        </div>
    </div>

    <!-- Workspace Tabs -->
    <div class="border-b border-zinc-200">
        <nav class="-mb-px flex flex-wrap gap-2" aria-label="Tab Coming Soon">
            <button type="button" data-cs-tab="appearance" onclick="switchCsTab('appearance')" class="cs-tab-btn inline-flex items-center gap-2 border-b-2 border-zinc-900 px-3 py-2.5 text-xs font-semibold text-zinc-900 cursor-pointer">
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/></svg>
                <span>Tampilan, Logo &amp; Sosial</span>
            </button>
            <button type="button" data-cs-tab="schedule" onclick="switchCsTab('schedule')" class="cs-tab-btn inline-flex items-center gap-2 border-b-2 border-transparent px-3 py-2.5 text-xs font-medium text-zinc-500 hover:text-zinc-900 cursor-pointer">
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <span>Status &amp; Jadwal Tayang</span>
            </button>
            <button type="button" data-cs-tab="gallery" onclick="switchCsTab('gallery')" class="cs-tab-btn inline-flex items-center gap-2 border-b-2 border-transparent px-3 py-2.5 text-xs font-medium text-zinc-500 hover:text-zinc-900 cursor-pointer">
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <span>Galeri Marquee ({{ count($galleryImages) }})</span>
            </button>
        </nav>
    </div>

    <!-- MAIN SETTINGS FORM (Wraps Tab: Appearance + Tab: Schedule) -->
    <form action="{{ route('admin.coming-soon.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6" id="cs-main-form">
        @csrf

        <!-- TAB 1: APPEARANCE, LOGO, SOCIAL + LIVE PREVIEW -->
        <div id="cs-panel-appearance" class="cs-tab-panel grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">

            <!-- Left Column: Editor Controls -->
            <div class="xl:col-span-7 space-y-6">

                <!-- Text & Shader Theme Card -->
                <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-2xs space-y-5">
                    <div class="border-b border-zinc-100 pb-3">
                        <h2 class="text-sm font-semibold text-zinc-900">Konten &amp; Tema Shader</h2>
                        <p class="text-xs text-zinc-500 mt-0.5">Teks utama dan palet warna latar belakang WebGL.</p>
                    </div>

                    <div class="space-y-1.5">
                        <label for="shader_palette" class="block text-xs font-semibold text-zinc-700">Tema Warna Shader</label>
                        <div class="relative">
                            <select
                                id="shader_palette"
                                name="shader_palette"
                                onchange="syncCsPreview()"
                                class="h-10 w-full appearance-none rounded-lg border border-zinc-200 bg-white pl-3.5 pr-9 text-sm text-zinc-900 shadow-2xs focus:border-zinc-950 focus:outline-hidden focus:ring-1 focus:ring-zinc-950 cursor-pointer"
                            >
                                <option value="aurora" @selected($currentPalette === 'aurora')>Aurora (Hijau Zamrud &amp; Biru)</option>
                                <option value="nebula" @selected($currentPalette === 'nebula')>Nebula (Indigo &amp; Violet)</option>
                                <option value="ember" @selected($currentPalette === 'ember')>Ember (Emas &amp; Amber)</option>
                            </select>
                            <svg class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-zinc-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <label for="title" class="block text-xs font-semibold text-zinc-700">Judul Utama</label>
                        <input
                            type="text"
                            id="title"
                            name="title"
                            value="{{ $currentTitle }}"
                            required
                            oninput="syncCsPreview()"
                            class="w-full rounded-lg border border-zinc-200 px-3.5 py-2 text-sm text-zinc-900 shadow-2xs focus:border-zinc-950 focus:outline-hidden focus:ring-1 focus:ring-zinc-950"
                        >
                    </div>

                    <div class="space-y-1.5">
                        <label for="subtitle" class="block text-xs font-semibold text-zinc-700">Deskripsi Singkat</label>
                        <textarea
                            id="subtitle"
                            name="subtitle"
                            rows="3"
                            oninput="syncCsPreview()"
                            class="w-full rounded-lg border border-zinc-200 px-3.5 py-2 text-sm text-zinc-900 shadow-2xs focus:border-zinc-950 focus:outline-hidden focus:ring-1 focus:ring-zinc-950"
                        >{{ $currentSubtitle }}</textarea>
                    </div>
                </div>

                <!-- Logo & Background Card -->
                <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-2xs space-y-5">
                    <div class="border-b border-zinc-100 pb-3">
                        <h2 class="text-sm font-semibold text-zinc-900">Logo &amp; Latar Logo</h2>
                        <p class="text-xs text-zinc-500 mt-0.5">Unggah logo khusus halaman Coming Soon dan atur warna latar belakangnya.</p>
                    </div>

                    <div class="flex flex-col sm:flex-row sm:items-center gap-4">
                        <div id="cs-admin-logo-box" class="flex h-16 w-16 shrink-0 items-center justify-center rounded-full border p-2 shadow-2xs {{ $logoPreviewBgClass }}">
                            <img id="cs-admin-logo-img" src="{{ $logoPreviewUrl }}" alt="Preview Logo Coming Soon" class="h-11 w-11 object-contain">
                        </div>

                        <div class="grid flex-1 grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="space-y-1.5">
                                <label for="logo_file" class="block text-xs font-semibold text-zinc-700">Unggah Logo Baru</label>
                                <input type="file" id="logo_file" name="logo_file" accept=".png,.jpg,.jpeg,.svg,.webp" onchange="previewLogoUpload(this)" class="block w-full text-xs text-zinc-600 file:mr-3 file:rounded-lg file:border file:border-zinc-200 file:bg-zinc-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-zinc-700 hover:file:bg-zinc-100 cursor-pointer">
                                <p class="text-[11px] text-zinc-400">PNG, SVG, JPG, WEBP (maks. 10 MB).</p>
                            </div>

                            <div class="space-y-1.5">
                                <label for="logo_bg" class="block text-xs font-semibold text-zinc-700">Background Logo</label>
                                <div class="relative">
                                    <select id="logo_bg" name="logo_bg" onchange="syncCsPreview()" class="h-10 w-full appearance-none rounded-lg border border-zinc-200 bg-white pl-3.5 pr-9 text-sm text-zinc-900 shadow-2xs focus:border-zinc-950 focus:outline-hidden focus:ring-1 focus:ring-zinc-950 cursor-pointer">
                                        <option value="white" @selected($currentLogoBg === 'white')>Putih</option>
                                        <option value="dark" @selected($currentLogoBg === 'dark')>Hijau Gelap</option>
                                        <option value="glass" @selected($currentLogoBg === 'glass')>Transparan Blur (Glass)</option>
                                        <option value="transparent" @selected($currentLogoBg === 'transparent')>Tanpa Background</option>
                                    </select>
                                    <svg class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-zinc-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <label for="logo" class="block text-xs font-semibold text-zinc-700">Path / URL Logo</label>
                        <input type="text" id="logo" name="logo" value="{{ $currentLogo }}" placeholder="images/header.png" oninput="syncCsPreview()" class="w-full rounded-lg border border-zinc-200 px-3.5 py-2 text-sm text-zinc-900 shadow-2xs focus:border-zinc-950 focus:outline-hidden focus:ring-1 focus:ring-zinc-950">
                    </div>
                </div>

                <!-- Social Media Links Card -->
                <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-2xs space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 border-b border-zinc-100 pb-3">
                        <div>
                            <h2 class="text-sm font-semibold text-zinc-900">Tombol Link Sosial Media</h2>
                            <p class="text-xs text-zinc-500 mt-0.5">Tambahkan atau hapus tombol tautan media sosial.</p>
                        </div>
                        <button type="button" onclick="addSocialLinkRow()" class="inline-flex items-center gap-1.5 rounded-lg bg-zinc-900 px-3 py-1.5 text-xs font-semibold text-white shadow-xs hover:bg-zinc-800 transition-colors cursor-pointer self-start sm:self-auto">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            Tambah Sosial Media
                        </button>
                    </div>

                    <div id="coming-soon-social-container" class="space-y-3">
                        @forelse ($socialLinks as $index => $link)
                            <div class="cs-social-row grid grid-cols-1 md:grid-cols-12 gap-3 items-end rounded-xl border border-zinc-200 bg-zinc-50/50 p-3.5">
                                <div class="md:col-span-3 space-y-1">
                                    <label class="block text-[11px] font-semibold text-zinc-600">Platform</label>
                                    <div class="relative">
                                        <select name="social_links[{{ $index }}][platform]" onchange="syncCsPreview()" class="h-9 w-full appearance-none rounded-lg border border-zinc-200 bg-white pl-3 pr-8 text-xs text-zinc-900 focus:border-zinc-950 focus:outline-hidden focus:ring-1 focus:ring-zinc-950 cursor-pointer">
                                            @php $pf = $link['platform'] ?? 'instagram'; @endphp
                                            <option value="instagram" @selected($pf === 'instagram')>Instagram</option>
                                            <option value="facebook" @selected($pf === 'facebook')>Facebook</option>
                                            <option value="youtube" @selected($pf === 'youtube')>YouTube</option>
                                            <option value="tiktok" @selected($pf === 'tiktok')>TikTok</option>
                                            <option value="whatsapp" @selected($pf === 'whatsapp')>WhatsApp</option>
                                            <option value="threads" @selected($pf === 'threads')>Threads</option>
                                            <option value="website" @selected($pf === 'website')>Website</option>
                                        </select>
                                        <svg class="pointer-events-none absolute right-2.5 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-zinc-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                                    </div>
                                </div>
                                <div class="md:col-span-3 space-y-1">
                                    <label class="block text-[11px] font-semibold text-zinc-600">Label</label>
                                    <input type="text" name="social_links[{{ $index }}][label]" value="{{ $link['label'] ?? '' }}" placeholder="Instagram" required oninput="syncCsPreview()" class="h-9 w-full rounded-lg border border-zinc-200 bg-white px-3 text-xs text-zinc-900 focus:border-zinc-950 focus:outline-hidden focus:ring-1 focus:ring-zinc-950">
                                </div>
                                <div class="md:col-span-4 space-y-1">
                                    <label class="block text-[11px] font-semibold text-zinc-600">URL Tautan</label>
                                    <input type="url" name="social_links[{{ $index }}][url]" value="{{ $link['url'] ?? '' }}" placeholder="https://..." required class="h-9 w-full rounded-lg border border-zinc-200 bg-white px-3 text-xs text-zinc-900 focus:border-zinc-950 focus:outline-hidden focus:ring-1 focus:ring-zinc-950">
                                </div>
                                <div class="md:col-span-2 flex justify-end">
                                    <button type="button" onclick="this.closest('.cs-social-row').remove(); syncCsPreview();" class="inline-flex h-9 w-full items-center justify-center rounded-lg border border-red-200 bg-white px-3 text-xs font-medium text-red-600 hover:bg-red-50 transition-colors cursor-pointer">
                                        Hapus
                                    </button>
                                </div>
                            </div>
                        @empty
                            <p id="coming-soon-social-empty" class="text-xs text-zinc-400 py-2">Belum ada tombol sosial media. Klik <strong>Tambah Sosial Media</strong> untuk menambahkan.</p>
                        @endforelse
                    </div>
                </div>

                <!-- Google Reviews Button Card (Dynamic Repeater) -->
                @php
                    $mapsLinks = old('maps_links', \App\Support\ComingSoon::mapsLinks());
                    if (! is_array($mapsLinks)) {
                        $mapsLinks = [];
                    }
                @endphp
                <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-2xs space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 border-b border-zinc-100 pb-3">
                        <div>
                            <h2 class="text-sm font-semibold text-zinc-900">Tombol Ulasan Google</h2>
                            <p class="text-xs text-zinc-500 mt-0.5">Tambahkan satu atau beberapa tautan Ulasan Google (Google Reviews) yang tampil tepat di bawah tombol sosial media.</p>
                        </div>
                        <button type="button" onclick="addMapsLinkRow()" class="inline-flex items-center gap-1.5 rounded-lg bg-zinc-900 px-3 py-1.5 text-xs font-semibold text-white shadow-xs hover:bg-zinc-800 transition-colors cursor-pointer self-start sm:self-auto">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            Tambah Ulasan
                        </button>
                    </div>

                    <div id="coming-soon-maps-container" class="space-y-3">
                        @forelse ($mapsLinks as $index => $map)
                            <div class="cs-maps-row grid grid-cols-1 md:grid-cols-12 gap-3 items-end rounded-xl border border-zinc-200 bg-zinc-50/50 p-3.5">
                                <div class="md:col-span-4 space-y-1">
                                    <label class="block text-[11px] font-semibold text-zinc-600">Label Tombol</label>
                                    <input type="text" name="maps_links[{{ $index }}][label]" value="{{ $map['label'] ?? '' }}" placeholder="Ulasan Google SAANS" required oninput="syncCsPreview()" class="h-9 w-full rounded-lg border border-zinc-200 bg-white px-3 text-xs text-zinc-900 focus:border-zinc-950 focus:outline-hidden focus:ring-1 focus:ring-zinc-950">
                                </div>
                                <div class="md:col-span-6 space-y-1">
                                    <label class="block text-[11px] font-semibold text-zinc-600">URL Ulasan Google</label>
                                    <input type="url" name="maps_links[{{ $index }}][url]" value="{{ $map['url'] ?? '' }}" placeholder="https://g.page/r/..." required class="h-9 w-full rounded-lg border border-zinc-200 bg-white px-3 text-xs text-zinc-900 focus:border-zinc-950 focus:outline-hidden focus:ring-1 focus:ring-zinc-950">
                                </div>
                                <div class="md:col-span-2 flex justify-end">
                                    <button type="button" onclick="this.closest('.cs-maps-row').remove(); syncCsPreview();" class="inline-flex h-9 w-full items-center justify-center rounded-lg border border-red-200 bg-white px-3 text-xs font-medium text-red-600 hover:bg-red-50 transition-colors cursor-pointer">
                                        Hapus
                                    </button>
                                </div>
                            </div>
                        @empty
                            <p id="coming-soon-maps-empty" class="text-xs text-zinc-400 py-2">Belum ada tombol Ulasan Google. Klik <strong>Tambah Ulasan</strong> untuk menambahkan.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Right Column: Sticky Live Preview Card -->
            <div class="xl:col-span-5 xl:sticky xl:top-24 space-y-4">
                <div class="rounded-2xl border border-zinc-200 bg-white p-4 shadow-2xs space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-zinc-900">Pratinjau Kartu Tengah</span>
                        <span class="text-[11px] text-zinc-400">Update real-time</span>
                    </div>

                    <div id="cs-live-card" class="relative overflow-hidden rounded-xl p-7 text-center text-white transition-colors duration-300 bg-[#050B09]">
                        <div class="relative z-10 flex flex-col items-center">
                            <div class="mb-4 inline-flex items-center gap-2.5">
                                <img id="cs-live-logo" src="{{ $logoPreviewUrl }}" alt="Logo" class="h-9 w-9 rounded-full object-contain {{ $logoPreviewBgClass }}">
                                <div class="text-left">
                                    <span class="block text-xs font-bold tracking-wide text-white">{{ config('glowtide.site.name', 'SAANS') }}</span>
                                    <span class="block text-[10px] text-white/65">Sekolah Alam Anak Saleh</span>
                                </div>
                            </div>

                            <h3 id="cs-live-title" class="text-lg font-bold leading-snug text-white">
                                {{ $currentTitle }}
                            </h3>

                            <p id="cs-live-subtitle" class="mt-2 text-xs leading-relaxed text-white/75 line-clamp-3">
                                {{ $currentSubtitle }}
                            </p>

                            <div id="cs-live-socials" class="mt-4 flex flex-wrap items-center justify-center gap-1.5">
                                @foreach ($socialLinks as $link)
                                    <span class="inline-flex items-center rounded-full border border-white/20 bg-white/10 px-2.5 py-1 text-[10px] font-medium text-white">{{ $link['label'] ?? '' }}</span>
                                @endforeach
                            </div>

                            <div id="cs-live-maps" class="mt-2.5 flex flex-wrap items-center justify-center gap-1.5 {{ count($mapsLinks) === 0 ? 'hidden' : '' }}">
                                @foreach ($mapsLinks as $map)
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-400/30 bg-emerald-500/15 px-3 py-1 text-[10px] font-semibold text-white">
                                        <svg class="h-3 w-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16a1 1 0 0 1 1 1v11a1 1 0 0 1-1 1H7l-4 4V5a1 1 0 0 1 1-1z"/><path d="M8.5 12.2l4.8-4.8 1.9 1.9-4.8 4.8H8.5v-1.9z"/><path d="M13.5 14h3.5"/></svg>
                                        <span>{{ $map['label'] ?? '' }}</span>
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <p class="text-[11px] text-zinc-400 text-center">
                        Untuk melihat efek penuh animasi WebGL Edge-Blur Marquee, klik tombol <strong>Pratinjau Live</strong> di atas.
                    </p>
                </div>

                <!-- Permanent QR Code Card -->
                @php
                    $permanentUrl = route('coming-soon.public');
                @endphp
                <div
                    id="cs-qr-container"
                    data-url="{{ $permanentUrl }}"
                    data-logo="{{ $logoPreviewUrl }}"
                    data-logo-bg="{{ $currentLogoBg }}"
                    class="rounded-2xl border border-zinc-200 bg-white p-5 shadow-2xs space-y-4"
                >
                    <div class="flex items-start justify-between gap-3 border-b border-zinc-100 pb-3">
                        <div>
                            <h3 class="text-xs font-semibold text-zinc-900">QR Code Halaman Permanen</h3>
                            <p class="text-[11px] text-zinc-500 mt-0.5">Tetap bisa diakses meskipun status Coming Soon di beranda utama dinonaktifkan.</p>
                        </div>
                        <span class="inline-flex items-center rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-600/20 shrink-0">Permanen</span>
                    </div>

                    <div class="flex flex-col items-center justify-center rounded-xl border border-zinc-100 bg-zinc-50/70 p-4">
                        <div class="h-44 w-44 overflow-hidden rounded-xl border border-zinc-200/80 bg-white p-2 shadow-2xs">
                            <canvas id="cs-qr-canvas" class="block h-full w-full"></canvas>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 rounded-lg border border-zinc-200 bg-zinc-50 px-3 py-2">
                        <input
                            type="text"
                            readonly
                            value="{{ $permanentUrl }}"
                            class="w-full bg-transparent text-[11px] font-mono text-zinc-700 focus:outline-hidden"
                            aria-label="URL Permanen Coming Soon"
                        >
                        <button type="button" id="cs-qr-copy-url" class="shrink-0 rounded-md border border-zinc-200 bg-white px-2.5 py-1 text-[11px] font-semibold text-zinc-700 hover:bg-zinc-100 transition-colors cursor-pointer">
                            Salin
                        </button>
                    </div>

                    <div class="grid grid-cols-2 gap-2.5">
                        <button type="button" id="cs-qr-download-png" class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-zinc-900 px-3 py-2 text-xs font-semibold text-white shadow-xs hover:bg-zinc-800 transition-colors cursor-pointer">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            <span>Unduh PNG</span>
                        </button>
                        <button type="button" id="cs-qr-download-svg" class="inline-flex items-center justify-center gap-1.5 rounded-lg border border-zinc-200 bg-white px-3 py-2 text-xs font-semibold text-zinc-700 hover:bg-zinc-50 transition-colors cursor-pointer">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            <span>Unduh SVG</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 2: STATUS & SCHEDULE -->
        <div id="cs-panel-schedule" class="cs-tab-panel hidden space-y-6">
            <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-2xs space-y-5">
                <div class="border-b border-zinc-100 pb-3">
                    <h2 class="text-sm font-semibold text-zinc-900">Aktivasi &amp; Jadwal Penayangan</h2>
                    <p class="text-xs text-zinc-500 mt-0.5">Tentukan apakah halaman Coming Soon aktif sekarang atau dijadwalkan pada rentang waktu tertentu.</p>
                </div>

                <label for="enabled" class="flex items-start justify-between gap-4 rounded-xl border border-zinc-200/80 bg-zinc-50/70 p-4 cursor-pointer hover:bg-zinc-50 transition-colors">
                    <div class="space-y-1">
                        <span class="block text-sm font-semibold text-zinc-900">Aktifkan Halaman Coming Soon</span>
                        <span class="block text-xs text-zinc-500">Saat aktif, pengunjung yang membuka halaman utama website akan melihat halaman Coming Soon. Panel admin dan halaman login tetap dapat diakses secara langsung.</span>
                    </div>
                    <div class="relative inline-flex items-center shrink-0 pt-0.5">
                        <input type="hidden" name="enabled" value="0">
                        <input
                            type="checkbox"
                            id="enabled"
                            name="enabled"
                            value="1"
                            {{ $isEnabled ? 'checked' : '' }}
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
        </div>

        <!-- Action Bar aligned with Left Column / Social Media Card -->
        <div id="cs-main-submit-bar" class="grid grid-cols-1 xl:grid-cols-12 gap-6">
            <div class="xl:col-span-7 flex items-center justify-end gap-3 rounded-xl border border-zinc-200 bg-white px-6 py-4 shadow-2xs">
                <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center justify-center rounded-lg border border-zinc-200 bg-white px-4 py-2 text-xs font-semibold text-zinc-700 hover:bg-zinc-50 transition-colors">
                    Batal
                </a>
                <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-zinc-900 px-5 py-2 text-xs font-semibold text-white shadow-xs hover:bg-zinc-800 transition-colors cursor-pointer">
                    Simpan Pengaturan
                </button>
            </div>
        </div>
    </form>

    <!-- TAB 3: DEDICATED COMING SOON GALLERY FORM -->
    <div id="cs-panel-gallery" class="cs-tab-panel hidden">
        <form action="{{ route('admin.coming-soon.gallery.update') }}" method="POST" enctype="multipart/form-data" class="rounded-xl border border-zinc-200 bg-white p-6 shadow-2xs space-y-5">
            @csrf

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 border-b border-zinc-100 pb-4">
                <div>
                    <h2 class="text-sm font-semibold text-zinc-900">Galeri Foto Coming Soon</h2>
                    <p class="text-xs text-zinc-500 mt-0.5">Foto khusus untuk animasi marquee WebGL di halaman Coming Soon (terpisah dari Galeri Kegiatan beranda).</p>
                </div>
                <button type="button" onclick="addComingSoonImageCard()" class="inline-flex items-center gap-1.5 rounded-lg bg-zinc-900 px-3.5 py-2 text-xs font-semibold text-white shadow-xs hover:bg-zinc-800 transition-colors cursor-pointer self-start sm:self-auto">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Tambah Foto
                </button>
            </div>

            <div id="coming-soon-gallery-container" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach ($galleryImages as $index => $item)
                    <div class="cs-image-card rounded-xl border border-zinc-200 bg-zinc-50/40 p-4 space-y-3">
                        <div class="flex items-center justify-between border-b border-zinc-100 pb-2.5">
                            <span class="text-xs font-bold text-zinc-900">Foto #{{ $index + 1 }}</span>
                            <button type="button" onclick="this.closest('.cs-image-card').remove()" class="text-xs text-red-600 hover:text-red-700 font-medium inline-flex items-center gap-1 cursor-pointer">
                                Hapus
                            </button>
                        </div>

                        <input type="hidden" name="images[{{ $index }}][existing_img]" value="{{ $item['img'] ?? '' }}">

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                            <div class="sm:col-span-1 space-y-2">
                                <div class="relative aspect-4/3 rounded-lg overflow-hidden border border-zinc-200 bg-zinc-100 flex items-center justify-center">
                                    @if (!empty($item['img']))
                                        <img src="{{ str_starts_with($item['img'], 'http') ? $item['img'] : asset(ltrim(str_replace('public/', '', $item['img']), '/')) }}" alt="{{ $item['alt'] ?? '' }}" class="cs-gallery-thumb h-full w-full object-cover">
                                    @else
                                        <span class="text-[11px] text-zinc-400">Belum ada foto</span>
                                    @endif
                                </div>
                                <input type="file" name="images[{{ $index }}][new_img]" accept="image/*" onchange="previewGalleryThumb(this)" class="w-full text-[11px] text-zinc-500 file:mr-2 file:py-1 file:px-2 file:rounded-md file:border-0 file:text-[11px] file:font-semibold file:bg-zinc-200/70 file:text-zinc-700 hover:file:bg-zinc-200 cursor-pointer">
                            </div>

                            <div class="sm:col-span-2 space-y-2.5">
                                <div class="space-y-1">
                                    <label class="block text-xs font-semibold text-zinc-700">Deskripsi / Alt Foto</label>
                                    <input type="text" name="images[{{ $index }}][alt]" value="{{ $item['alt'] ?? '' }}" placeholder="Contoh: Kegiatan belajar di alam SAANS" class="w-full rounded-lg border border-zinc-200 bg-white px-3 py-1.5 text-xs text-zinc-900 shadow-2xs focus:border-zinc-950 focus:outline-hidden focus:ring-1 focus:ring-zinc-950">
                                </div>

                                <div class="space-y-1">
                                    <label class="block text-[11px] font-medium text-zinc-500">Atau URL Gambar Eksternal (CORS-enabled):</label>
                                    <input type="text" name="images[{{ $index }}][img_url]" value="{{ str_starts_with($item['img'] ?? '', 'http') ? $item['img'] : '' }}" placeholder="https://..." class="w-full rounded-lg border border-zinc-200 bg-white px-2.5 py-1 text-xs text-zinc-900 focus:outline-hidden focus:ring-1 focus:ring-zinc-950">
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="flex items-center justify-end pt-3 border-t border-zinc-100">
                <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-zinc-900 px-5 py-2 text-xs font-semibold text-white shadow-xs hover:bg-zinc-800 transition-colors cursor-pointer">
                    Simpan Galeri Coming Soon
                </button>
            </div>
        </form>
    </div>

</div>

@push('scripts')
@vite(['resources/js/coming-soon-qr.ts'])
<script>
    function switchCsTab(tab) {
        const panels = {
            appearance: document.getElementById('cs-panel-appearance'),
            schedule: document.getElementById('cs-panel-schedule'),
            gallery: document.getElementById('cs-panel-gallery'),
        };
        const submitBar = document.getElementById('cs-main-submit-bar');

        Object.entries(panels).forEach(([key, el]) => {
            if (!el) return;
            el.classList.toggle('hidden', key !== tab);
        });

        if (submitBar) {
            submitBar.classList.toggle('hidden', tab === 'gallery');
        }

        document.querySelectorAll('.cs-tab-btn').forEach((btn) => {
            const active = btn.dataset.csTab === tab;
            btn.classList.toggle('border-zinc-900', active);
            btn.classList.toggle('text-zinc-900', active);
            btn.classList.toggle('font-semibold', active);
            btn.classList.toggle('border-transparent', !active);
            btn.classList.toggle('text-zinc-500', !active);
            btn.classList.toggle('font-medium', !active);
        });

        try {
            localStorage.setItem('saans_cs_tab', tab);
        } catch (e) {}
    }

    function syncCsPreview() {
        const badge = document.getElementById('badge_text')?.value || 'Segera Hadir';
        const title = document.getElementById('title')?.value || '';
        const subtitle = document.getElementById('subtitle')?.value || '';
        const palette = document.getElementById('shader_palette')?.value || 'aurora';
        const logoBg = document.getElementById('logo_bg')?.value || 'white';

        const badgeEl = document.getElementById('cs-live-badge-text');
        const titleEl = document.getElementById('cs-live-title');
        const subtitleEl = document.getElementById('cs-live-subtitle');
        const cardEl = document.getElementById('cs-live-card');
        const liveLogo = document.getElementById('cs-live-logo');
        const adminLogoBox = document.getElementById('cs-admin-logo-box');
        const socialsWrap = document.getElementById('cs-live-socials');

        if (badgeEl) badgeEl.textContent = badge;
        if (titleEl) titleEl.textContent = title;
        if (subtitleEl) subtitleEl.textContent = subtitle;

        const paletteBg = {
            aurora: '#050B09',
            nebula: '#070612',
            ember: '#0F0805',
        };
        if (cardEl) {
            cardEl.style.backgroundColor = paletteBg[palette] || paletteBg.aurora;
        }

        const bgMap = {
            white: ['bg-white', 'border-zinc-200'],
            dark: ['bg-emerald-950', 'border-emerald-800'],
            glass: ['bg-white/20', 'border-white/30'],
            transparent: ['bg-transparent', 'border-transparent'],
        };
        [liveLogo, adminLogoBox].forEach((el) => {
            if (!el) return;
            Object.values(bgMap).flat().forEach((c) => el.classList.remove(c));
            (bgMap[logoBg] || bgMap.white).forEach((c) => el.classList.add(c));
        });

        if (socialsWrap) {
            const labels = Array.from(document.querySelectorAll('.cs-social-row input[name$="[label]"]'))
                .map((input) => input.value.trim())
                .filter(Boolean);
            socialsWrap.innerHTML = labels
                .map((lbl) => `<span class="inline-flex items-center rounded-full border border-white/20 bg-white/10 px-2.5 py-1 text-[10px] font-medium text-white">${lbl.replace(/</g, '&lt;')}</span>`)
                .join('');
        }

        const mapsWrap = document.getElementById('cs-live-maps');
        if (mapsWrap) {
            const mapLabels = Array.from(document.querySelectorAll('.cs-maps-row input[name$="[label]"]'))
                .map((input) => input.value.trim())
                .filter(Boolean);
            mapsWrap.classList.toggle('hidden', mapLabels.length === 0);
            mapsWrap.innerHTML = mapLabels
                .map((lbl) => `<span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-400/30 bg-emerald-500/15 px-3 py-1 text-[10px] font-semibold text-white"><svg class="h-3 w-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16a1 1 0 0 1 1 1v11a1 1 0 0 1-1 1H7l-4 4V5a1 1 0 0 1 1-1z"/><path d="M8.5 12.2l4.8-4.8 1.9 1.9-4.8 4.8H8.5v-1.9z"/><path d="M13.5 14h3.5"/></svg><span>${lbl.replace(/</g, '&lt;')}</span></span>`)
                .join('');
        }
    }

    let csMapsCount = {{ count($mapsLinks) }};
    function addMapsLinkRow() {
        const emptyEl = document.getElementById('coming-soon-maps-empty');
        if (emptyEl) emptyEl.remove();

        const idx = csMapsCount++;
        const container = document.getElementById('coming-soon-maps-container');
        const row = document.createElement('div');
        row.className = 'cs-maps-row grid grid-cols-1 md:grid-cols-12 gap-3 items-end rounded-xl border border-zinc-200 bg-zinc-50/50 p-3.5';
        row.innerHTML = `
            <div class="md:col-span-4 space-y-1">
                <label class="block text-[11px] font-semibold text-zinc-600">Label Tombol</label>
                <input type="text" name="maps_links[${idx}][label]" value="" placeholder="Ulasan Google SAANS" required oninput="syncCsPreview()" class="h-9 w-full rounded-lg border border-zinc-200 bg-white px-3 text-xs text-zinc-900 focus:border-zinc-950 focus:outline-hidden focus:ring-1 focus:ring-zinc-950">
            </div>
            <div class="md:col-span-6 space-y-1">
                <label class="block text-[11px] font-semibold text-zinc-600">URL Ulasan Google</label>
                <input type="url" name="maps_links[${idx}][url]" value="" placeholder="https://g.page/r/..." required class="h-9 w-full rounded-lg border border-zinc-200 bg-white px-3 text-xs text-zinc-900 focus:border-zinc-950 focus:outline-hidden focus:ring-1 focus:ring-zinc-950">
            </div>
            <div class="md:col-span-2 flex justify-end">
                <button type="button" onclick="this.closest('.cs-maps-row').remove(); syncCsPreview();" class="inline-flex h-9 w-full items-center justify-center rounded-lg border border-red-200 bg-white px-3 text-xs font-medium text-red-600 hover:bg-red-50 transition-colors cursor-pointer">
                    Hapus
                </button>
            </div>
        `;
        container.appendChild(row);
    }

    function previewLogoUpload(input) {
        const file = input.files && input.files[0];
        if (!file) return;
        const url = URL.createObjectURL(file);
        const adminImg = document.getElementById('cs-admin-logo-img');
        const liveImg = document.getElementById('cs-live-logo');
        if (adminImg) adminImg.src = url;
        if (liveImg) liveImg.src = url;
    }

    function previewGalleryThumb(input) {
        const file = input.files && input.files[0];
        if (!file) return;
        const url = URL.createObjectURL(file);
        const box = input.closest('div')?.querySelector('.aspect-4\\/3');
        if (box) {
            box.innerHTML = `<img src="${url}" alt="Preview" class="h-full w-full object-cover">`;
        }
    }

    let csSocialCount = {{ count($socialLinks) }};
    function addSocialLinkRow() {
        const emptyEl = document.getElementById('coming-soon-social-empty');
        if (emptyEl) emptyEl.remove();

        const idx = csSocialCount++;
        const container = document.getElementById('coming-soon-social-container');
        const row = document.createElement('div');
        row.className = 'cs-social-row grid grid-cols-1 md:grid-cols-12 gap-3 items-end rounded-xl border border-zinc-200 bg-zinc-50/50 p-3.5';
        row.innerHTML = `
            <div class="md:col-span-3 space-y-1">
                <label class="block text-[11px] font-semibold text-zinc-600">Platform</label>
                <div class="relative">
                    <select name="social_links[${idx}][platform]" onchange="syncCsPreview()" class="h-9 w-full appearance-none rounded-lg border border-zinc-200 bg-white pl-3 pr-8 text-xs text-zinc-900 focus:border-zinc-950 focus:outline-hidden focus:ring-1 focus:ring-zinc-950 cursor-pointer">
                        <option value="instagram">Instagram</option>
                        <option value="facebook">Facebook</option>
                        <option value="youtube">YouTube</option>
                        <option value="tiktok">TikTok</option>
                        <option value="whatsapp">WhatsApp</option>
                        <option value="threads">Threads</option>
                        <option value="website">Website</option>
                    </select>
                    <svg class="pointer-events-none absolute right-2.5 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-zinc-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                </div>
            </div>
            <div class="md:col-span-3 space-y-1">
                <label class="block text-[11px] font-semibold text-zinc-600">Label</label>
                <input type="text" name="social_links[${idx}][label]" value="" placeholder="Instagram" required oninput="syncCsPreview()" class="h-9 w-full rounded-lg border border-zinc-200 bg-white px-3 text-xs text-zinc-900 focus:border-zinc-950 focus:outline-hidden focus:ring-1 focus:ring-zinc-950">
            </div>
            <div class="md:col-span-4 space-y-1">
                <label class="block text-[11px] font-semibold text-zinc-600">URL Tautan</label>
                <input type="url" name="social_links[${idx}][url]" value="" placeholder="https://..." required class="h-9 w-full rounded-lg border border-zinc-200 bg-white px-3 text-xs text-zinc-900 focus:border-zinc-950 focus:outline-hidden focus:ring-1 focus:ring-zinc-950">
            </div>
            <div class="md:col-span-2 flex justify-end">
                <button type="button" onclick="this.closest('.cs-social-row').remove(); syncCsPreview();" class="inline-flex h-9 w-full items-center justify-center rounded-lg border border-red-200 bg-white px-3 text-xs font-medium text-red-600 hover:bg-red-50 transition-colors cursor-pointer">
                    Hapus
                </button>
            </div>
        `;
        container.appendChild(row);
    }

    let csImageCount = {{ count($galleryImages) }};
    function addComingSoonImageCard() {
        const idx = csImageCount++;
        const container = document.getElementById('coming-soon-gallery-container');
        const card = document.createElement('div');
        card.className = 'cs-image-card rounded-xl border border-zinc-200 bg-zinc-50/40 p-4 space-y-3';
        card.innerHTML = `
            <div class="flex items-center justify-between border-b border-zinc-100 pb-2.5">
                <span class="text-xs font-bold text-zinc-900">Foto Baru</span>
                <button type="button" onclick="this.closest('.cs-image-card').remove()" class="text-xs text-red-600 hover:text-red-700 font-medium inline-flex items-center gap-1 cursor-pointer">
                    Hapus
                </button>
            </div>
            <input type="hidden" name="images[${idx}][existing_img]" value="">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                <div class="sm:col-span-1 space-y-2">
                    <div class="relative aspect-4/3 rounded-lg overflow-hidden border border-zinc-200 bg-zinc-100 flex items-center justify-center">
                        <span class="text-[11px] text-zinc-400">Pilih foto</span>
                    </div>
                    <input type="file" name="images[${idx}][new_img]" accept="image/*" onchange="previewGalleryThumb(this)" class="w-full text-[11px] text-zinc-500 file:mr-2 file:py-1 file:px-2 file:rounded-md file:border-0 file:text-[11px] file:font-semibold file:bg-zinc-200/70 file:text-zinc-700 hover:file:bg-zinc-200 cursor-pointer">
                </div>
                <div class="sm:col-span-2 space-y-2.5">
                    <div class="space-y-1">
                        <label class="block text-xs font-semibold text-zinc-700">Deskripsi / Alt Foto</label>
                        <input type="text" name="images[${idx}][alt]" value="" placeholder="Contoh: Kegiatan belajar di alam SAANS" class="w-full rounded-lg border border-zinc-200 bg-white px-3 py-1.5 text-xs text-zinc-900 shadow-2xs focus:border-zinc-950 focus:outline-hidden focus:ring-1 focus:ring-zinc-950">
                    </div>
                    <div class="space-y-1">
                        <label class="block text-[11px] font-medium text-zinc-500">Atau URL Gambar Eksternal (CORS-enabled):</label>
                        <input type="text" name="images[${idx}][img_url]" value="" placeholder="https://..." class="w-full rounded-lg border border-zinc-200 bg-white px-2.5 py-1 text-xs text-zinc-900 focus:outline-hidden focus:ring-1 focus:ring-zinc-950">
                    </div>
                </div>
            </div>
        `;
        container.appendChild(card);
    }

    document.addEventListener('DOMContentLoaded', () => {
        try {
            const savedTab = localStorage.getItem('saans_cs_tab');
            if (savedTab && ['appearance', 'schedule', 'gallery'].includes(savedTab)) {
                switchCsTab(savedTab);
            }
        } catch (e) {}
    });
</script>
@endpush
@endsection
