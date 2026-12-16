<!DOCTYPE html>
<html lang="id" class="h-full bg-zinc-950">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $activeFlayer ? $activeFlayer->title . ' — ' : 'Flayer & Tabloid — ' }}{{ config('glowtide.site.title', 'SAANS') }}</title>
    <link rel="icon" href="{{ \App\Support\SiteFavicon::url() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @viteReactRefresh
    @vite(['resources/css/app.css', 'resources/js/flayer-viewer.tsx'])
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
<body class="min-h-full bg-zinc-950 text-white antialiased">

    @php
        $flayerLogoUrl = \App\Support\ComingSoon::logoUrl();
        $flayerLogoBg = \App\Support\ComingSoon::settings()['logo_bg'] ?? 'white';
        $flayerLogoClass = match ($flayerLogoBg) {
            'dark' => 'border border-emerald-400/25 bg-emerald-950/95 p-1 shadow-lg',
            'glass' => 'border border-white/25 bg-white/15 p-1 backdrop-blur-md shadow-lg',
            'transparent' => 'bg-transparent p-0',
            default => 'border border-white/25 bg-white/95 p-1 shadow-lg',
        };
    @endphp

    <header class="border-b border-white/10 bg-zinc-950/90 backdrop-blur-md sticky top-0 z-30">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3.5 sm:px-6 lg:px-8">
            <a href="{{ url('/') }}" class="inline-flex items-center gap-3">
                <img src="{{ $flayerLogoUrl }}" alt="SAANS" class="h-10 w-10 rounded-full object-contain {{ $flayerLogoClass }}">
                <div>
                    <span class="block text-lg leading-none tracking-wide text-white" style="font-family: 'WeghorstItalic', sans-serif;">{{ config('glowtide.site.name', 'SAANS') }}</span>
                    <span class="block text-[10px] text-zinc-400">Flayer &amp; Tabloid Digital</span>
                </div>
            </a>

            <a href="{{ url('/') }}" class="inline-flex items-center gap-1.5 rounded-full border border-white/15 bg-white/5 px-3.5 py-1.5 text-xs font-medium text-zinc-200 hover:bg-white/10 transition-colors">
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                <span>Kembali ke Beranda</span>
            </a>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8 space-y-6">
        @if ($activeFlayer)
            <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4">
                <div class="space-y-1.5 max-w-2xl">
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-400/30 bg-emerald-500/10 px-3 py-0.5 text-[11px] font-semibold text-emerald-300">
                        Tabloid Interaktif
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-white">{{ $activeFlayer->title }}</h1>
                    @if ($activeFlayer->description)
                        <p class="text-xs sm:text-sm text-zinc-400 leading-relaxed">{{ $activeFlayer->description }}</p>
                    @endif
                </div>

                @if ($flayers->count() > 1)
                    <div class="flex flex-wrap items-center gap-2">
                        @foreach ($flayers as $item)
                            <a
                                href="{{ route('flayers.show', $item->slug) }}"
                                class="rounded-full px-3.5 py-1.5 text-xs font-semibold transition-colors {{ $item->id === $activeFlayer->id ? 'bg-emerald-500 text-zinc-950' : 'border border-white/15 bg-white/5 text-zinc-300 hover:bg-white/10' }}"
                            >
                                {{ $item->title }}
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            @php
                $viewerConfig = [
                    'title' => $activeFlayer->title,
                    'description' => $activeFlayer->description,
                    'pdfUrl' => $activeFlayer->pdfUrl(),
                    'publishedAt' => optional($activeFlayer->published_at)->format('d M Y'),
                ];
            @endphp

            <div id="flayer-viewer-root" data-config='@json($viewerConfig)'>
                <div class="flex min-h-[520px] items-center justify-center rounded-2xl border border-zinc-800 bg-zinc-900/60 p-8 text-center">
                    <p class="text-xs text-zinc-400">Memuat tampilan tabloid...</p>
                </div>
            </div>
        @else
            <div class="rounded-2xl border border-zinc-800 bg-zinc-900/50 p-16 text-center">
                <h1 class="text-lg font-bold text-white">Belum Ada Flayer yang Dipublikasikan</h1>
                <p class="mt-2 text-xs text-zinc-400">Silakan kembali lagi nanti untuk membaca edisi terbaru dari SAANS.</p>
                <a href="{{ url('/') }}" class="mt-6 inline-flex items-center rounded-full bg-white px-4 py-2 text-xs font-semibold text-zinc-950 hover:bg-zinc-200">
                    Kembali ke Beranda
                </a>
            </div>
        @endif
    </main>

</body>
</html>
