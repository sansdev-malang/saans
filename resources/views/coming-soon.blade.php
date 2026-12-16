<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $comingSoon['badge_text'] ?? 'Segera Hadir' }} — {{ $site['title'] ?? 'Sekolah Alam Anak Saleh (SAANS)' }}</title>
    <meta name="description" content="{{ $comingSoon['subtitle'] ?? ($site['description'] ?? '') }}">
    @php
        $faviconUrl = \App\Support\SiteFavicon::url($site ?? []);

        $marqueeImages = \App\Support\ComingSoon::marqueeImages();

        $comingSoonConfig = [
            'badgeText' => $comingSoon['badge_text'] ?? 'Segera Hadir',
            'title' => $comingSoon['title'] ?? 'Sesuatu yang Bermakna Sedang Disiapkan',
            'subtitle' => $comingSoon['subtitle'] ?? '',
            'shaderPalette' => $comingSoon['shader_palette'] ?? 'aurora',
            'siteName' => $site['name'] ?? 'SAANS',
            'siteTitle' => $site['title'] ?? 'Sekolah Alam Anak Saleh (SAANS) Malang',
            'logoUrl' => \App\Support\ComingSoon::logoUrl(),
            'logoBg' => $comingSoon['logo_bg'] ?? 'white',
            'images' => $marqueeImages,
            'socialLinks' => $comingSoon['social_links'] ?? [],
            'mapsLabel' => $comingSoon['maps_label'] ?? 'Lihat Lokasi di Google Maps',
            'mapsUrl' => $comingSoon['maps_url'] ?? '',
        ];
    @endphp
    <link rel="icon" href="{{ $faviconUrl }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @viteReactRefresh
    @vite(['resources/css/app.css', 'resources/js/coming-soon.tsx'])
    <style>
        @font-face {
            font-family: 'WeghorstItalic';
            src: url('{{ asset('font/' . rawurlencode('Weghorst-Italic ( Personal Used ).otf')) }}') format('opentype');
            font-weight: normal;
            font-style: italic;
            font-display: swap;
        }
    </style>
</head>
<body class="h-full overflow-x-hidden bg-[#050B09] text-white antialiased">

    @if (!empty($isPreview))
        <div class="relative z-30 border-b border-amber-400/30 bg-amber-500/15 backdrop-blur-md px-4 py-2 text-center text-xs text-amber-200">
            <span>Mode Pratinjau Coming Soon — Pengunjung publik hanya melihat halaman ini saat status aktif.</span>
            <a href="{{ route('admin.coming-soon') }}" class="ml-2 font-semibold underline underline-offset-4 hover:text-white">Kembali ke Pengaturan Admin</a>
        </div>
    @endif

    <div
        id="coming-soon-root"
        class="h-screen min-h-[640px] w-full"
        data-config='@json($comingSoonConfig)'
    >
        {{-- Fallback SSR content while React hydrates --}}
        <div class="flex h-full items-center justify-center px-6 text-center">
            <div class="max-w-2xl">
                <p class="text-xs font-semibold uppercase tracking-widest text-emerald-300">{{ $comingSoonConfig['badgeText'] }}</p>
                <h1 class="mt-3 text-3xl font-bold tracking-tight text-white sm:text-5xl">{{ $comingSoonConfig['title'] }}</h1>
                @if (!empty($comingSoonConfig['subtitle']))
                    <p class="mt-4 text-sm text-zinc-300 sm:text-base">{{ $comingSoonConfig['subtitle'] }}</p>
                @endif
            </div>
        </div>
    </div>

</body>
</html>
