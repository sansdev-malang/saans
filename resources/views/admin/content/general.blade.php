@extends('layouts.admin')

@section('title', 'Identitas & Kontak')
@section('page_title', 'Identitas & Kontak Sekolah')

@section('content')
<div class="space-y-6">

    <!-- Header Section -->
    <div class="flex items-center justify-between border-b border-zinc-200 pb-5">
        <div>
            <h1 class="text-xl font-bold tracking-tight text-zinc-900">Identitas & Kontak Sekolah</h1>
            <p class="text-xs text-zinc-500 mt-1">Konfigurasi nama institusi, deskripsi meta untuk SEO, dan informasi kontak resmi.</p>
        </div>
    </div>

    <!-- Form Card -->
    <form action="{{ route('admin.general.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <!-- General Info Card (Shadcn style) -->
        <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-2xs space-y-5">
            <h2 class="text-sm font-semibold text-zinc-900 border-b border-zinc-100 pb-3">Informasi Utama Website</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="space-y-1.5">
                    <label for="name" class="block text-xs font-semibold text-zinc-700">Singkatan / Brand Singkat</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $site['name'] ?? 'SAANS') }}" required class="w-full rounded-lg border border-zinc-200 px-3.5 py-2 text-sm text-zinc-900 shadow-2xs focus:border-zinc-950 focus:outline-hidden focus:ring-1 focus:ring-zinc-950">
                    <p class="text-[11px] text-zinc-400">Contoh: SAANS</p>
                </div>

                <div class="space-y-1.5">
                    <label for="title" class="block text-xs font-semibold text-zinc-700">Judul Lengkap (Meta Title / Tagline)</label>
                    <input type="text" id="title" name="title" value="{{ old('title', $site['title'] ?? '') }}" required class="w-full rounded-lg border border-zinc-200 px-3.5 py-2 text-sm text-zinc-900 shadow-2xs focus:border-zinc-950 focus:outline-hidden focus:ring-1 focus:ring-zinc-950">
                    <p class="text-[11px] text-zinc-400">Tampil pada judul tab browser dan hasil pencarian Google.</p>
                </div>
            </div>

            <div class="space-y-1.5">
                <label for="description" class="block text-xs font-semibold text-zinc-700">Deskripsi Meta (SEO)</label>
                <textarea id="description" name="description" rows="3" required class="w-full rounded-lg border border-zinc-200 px-3.5 py-2 text-sm text-zinc-900 shadow-2xs focus:border-zinc-950 focus:outline-hidden focus:ring-1 focus:ring-zinc-950">{{ old('description', $site['description'] ?? '') }}</textarea>
                <p class="text-[11px] text-zinc-400">Deskripsi singkat yang merangkum keunggulan dan visi Sekolah Alam Anak Saleh.</p>
            </div>
        </div>

        <!-- Contact Info Card -->
        <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-2xs space-y-5">
            <h2 class="text-sm font-semibold text-zinc-900 border-b border-zinc-100 pb-3">Informasi Kontak & Layanan</h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div class="space-y-1.5">
                    <label for="email" class="block text-xs font-semibold text-zinc-700">Email Utama Sekolah</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $site['email'] ?? '') }}" required class="w-full rounded-lg border border-zinc-200 px-3.5 py-2 text-sm text-zinc-900 shadow-2xs focus:border-zinc-950 focus:outline-hidden focus:ring-1 focus:ring-zinc-950">
                    <p class="text-[11px] text-zinc-400">Digunakan untuk tombol kontak umum & FAQ.</p>
                </div>

                <div class="space-y-1.5">
                    <label for="press_email" class="block text-xs font-semibold text-zinc-700">Email Informasi / PPDB</label>
                    <input type="email" id="press_email" name="press_email" value="{{ old('press_email', $site['press_email'] ?? '') }}" class="w-full rounded-lg border border-zinc-200 px-3.5 py-2 text-sm text-zinc-900 shadow-2xs focus:border-zinc-950 focus:outline-hidden focus:ring-1 focus:ring-zinc-950">
                    <p class="text-[11px] text-zinc-400">Digunakan pada kartu layanan kunjungan & PPDB.</p>
                </div>

                <div class="space-y-1.5">
                    <label for="press_phone" class="block text-xs font-semibold text-zinc-700">Nomor Telepon / WhatsApp</label>
                    <input type="text" id="press_phone" name="press_phone" value="{{ old('press_phone', $site['press_phone'] ?? '') }}" class="w-full rounded-lg border border-zinc-200 px-3.5 py-2 text-sm text-zinc-900 shadow-2xs focus:border-zinc-950 focus:outline-hidden focus:ring-1 focus:ring-zinc-950">
                    <p class="text-[11px] text-zinc-400">Contoh: (0341) 404000 atau +62 812-3456-7890</p>
                </div>
            </div>
        </div>

        <!-- Favicon Card -->
        @php
            $currentFavicon = old('favicon', $site['favicon'] ?? 'images/header.png');
            $currentFaviconBg = old('favicon_bg', $site['favicon_bg'] ?? 'transparent');
            $faviconPreviewUrl = \Illuminate\Support\Str::startsWith($currentFavicon, ['http://', 'https://'])
                ? $currentFavicon
                : asset($currentFavicon);
            $faviconPreviewBoxClass = match ($currentFaviconBg) {
                'white' => 'bg-white border-zinc-200',
                'dark' => 'bg-emerald-950 border-emerald-800',
                default => 'bg-zinc-50 border-dashed border-zinc-300',
            };
        @endphp
        <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-2xs space-y-5">
            <h2 class="text-sm font-semibold text-zinc-900 border-b border-zinc-100 pb-3">Favicon Website</h2>

            <div class="flex flex-col sm:flex-row sm:items-center gap-5">
                <div id="favicon-preview-box" class="flex h-16 w-16 shrink-0 items-center justify-center rounded-xl border p-2 shadow-2xs transition-colors {{ $faviconPreviewBoxClass }}">
                    <img id="favicon-preview-img" src="{{ $faviconPreviewUrl }}" alt="Preview Favicon" class="h-10 w-10 object-contain">
                </div>

                <div class="grid flex-1 grid-cols-1 md:grid-cols-3 gap-5">
                    <div class="space-y-1.5">
                        <label for="favicon_file" class="block text-xs font-semibold text-zinc-700">Unggah Favicon Baru</label>
                        <input type="file" id="favicon_file" name="favicon_file" accept=".ico,.png,.svg,.jpg,.jpeg,.webp" onchange="previewFaviconUpload(this)" class="block w-full text-xs text-zinc-600 file:mr-3 file:rounded-lg file:border file:border-zinc-200 file:bg-zinc-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-zinc-700 hover:file:bg-zinc-100 cursor-pointer">
                        <p class="text-[11px] text-zinc-400">Format: PNG, ICO, SVG, atau WEBP (maks. 10 MB).</p>
                    </div>

                    <div class="space-y-1.5">
                        <label for="favicon" class="block text-xs font-semibold text-zinc-700">Path / URL Favicon</label>
                        <input type="text" id="favicon" name="favicon" value="{{ $currentFavicon }}" placeholder="images/header.png" class="h-10 w-full rounded-lg border border-zinc-200 px-3.5 text-sm text-zinc-900 shadow-2xs focus:border-zinc-950 focus:outline-hidden focus:ring-1 focus:ring-zinc-950">
                        <p class="text-[11px] text-zinc-400">Otomatis terisi saat mengunggah file baru, atau isi path manual.</p>
                    </div>

                    <div class="space-y-1.5">
                        <label for="favicon_bg" class="block text-xs font-semibold text-zinc-700">Background Favicon</label>
                        <div class="relative">
                            <select id="favicon_bg" name="favicon_bg" onchange="syncFaviconBgPreview(this.value)" class="h-10 w-full appearance-none rounded-lg border border-zinc-200 bg-white pl-3.5 pr-9 text-sm text-zinc-900 shadow-2xs focus:border-zinc-950 focus:outline-hidden focus:ring-1 focus:ring-zinc-950 cursor-pointer">
                                <option value="transparent" @selected($currentFaviconBg === 'transparent')>Tanpa Background (Transparan)</option>
                                <option value="white" @selected($currentFaviconBg === 'white')>Putih</option>
                                <option value="dark" @selected($currentFaviconBg === 'dark')>Hijau Gelap</option>
                            </select>
                            <svg class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-zinc-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                        </div>
                        <p class="text-[11px] text-zinc-400">Latar belakang ikon tab browser.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sticky Submit Footer -->
        <div class="flex items-center justify-end gap-3 pt-4">
            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center justify-center rounded-lg border border-zinc-200 bg-white px-4 py-2 text-xs font-semibold text-zinc-700 shadow-2xs hover:bg-zinc-50 transition-colors">
                Batal
            </a>
            <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-zinc-900 px-5 py-2 text-xs font-semibold text-white shadow-xs hover:bg-zinc-800 transition-colors cursor-pointer">
                Simpan Perubahan
            </button>
        </div>
    </form>

</div>

@push('scripts')
<script>
    function syncFaviconBgPreview(bg) {
        const box = document.getElementById('favicon-preview-box');
        if (!box) return;
        const map = {
            transparent: ['bg-zinc-50', 'border-dashed', 'border-zinc-300'],
            white: ['bg-white', 'border-zinc-200'],
            dark: ['bg-emerald-950', 'border-emerald-800'],
        };
        Object.values(map).flat().forEach((c) => box.classList.remove(c));
        (map[bg] || map.transparent).forEach((c) => box.classList.add(c));
    }

    function previewFaviconUpload(input) {
        const file = input.files && input.files[0];
        if (!file) return;
        const img = document.getElementById('favicon-preview-img');
        if (img) img.src = URL.createObjectURL(file);
    }
</script>
@endpush
@endsection
